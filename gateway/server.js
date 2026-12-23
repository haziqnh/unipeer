require('dotenv').config();
const express = require('express');
const fs = require('fs');
const nodemailer = require('nodemailer');

const app = express();
app.use(express.json());

const GOOGLE_CALENDAR_API = 'https://www.googleapis.com' + '/calendar/v3/calendars/primary/events';

// Middleware 1: log every request (never log the OTP or access tokens)
app.use((req, res, next) => {
  const line = `[${new Date().toISOString()}] ${req.method} ${req.url}`;
  console.log(line);
  fs.appendFileSync('gateway.log', line + '\n');
  next();
});

// Middleware 2: only UNIPeer may call the gateway
app.use((req, res, next) => {
  if (req.headers['x-api-key'] !== process.env.GATEWAY_KEY) {
    const line = `[${new Date().toISOString()}] Rejected: bad API key`;
    console.log(line);
    fs.appendFileSync('gateway.log', line + '\n');
    return res.status(401).json({ error: 'Unauthorized' });
  }
  next();
});

const transporter = nodemailer.createTransport({
  service: 'gmail',
  auth: {
    user: process.env.GMAIL_USER,
    pass: process.env.GMAIL_APP_PASSWORD
  }
});

// Route 1: send OTP email
app.post('/send-otp', async (req, res) => {
  const { email, otp } = req.body;
  if (!email || !otp) {
    return res.status(400).json({ error: 'email and otp are required' });
  }
  try {
    const info = await transporter.sendMail({
      from: `"UNIPeer" <${process.env.GMAIL_USER}>`,
      to: email,
      subject: 'Your UNIPeer verification code',
      text: `Your code is ${otp}. It expires in 5 minutes. If this wasn't you, ignore this email.`
    });
    const line = `[${new Date().toISOString()}] OTP email sent to ${email} (id ${info.messageId})`;
    console.log(line);
    fs.appendFileSync('gateway.log', line + '\n');
    res.json({ sent: true });
  } catch (err) {
    console.error('Email error:', err.message);
    res.status(500).json({ sent: false, error: 'Email delivery failed' });
  }
});

// Route 2: create Google Calendar event
app.post('/calendar/events', async (req, res) => {
  const { accessToken, eventBody, withMeet } = req.body;
  if (!accessToken || !eventBody) {
    return res.status(400).json({ error: 'accessToken and eventBody are required' });
  }

  try {
    const url = `${GOOGLE_CALENDAR_API}?conferenceDataVersion=${withMeet ? 1 : 0}`;
    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${accessToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify(eventBody),
    });

    const data = await response.json();
    if (!response.ok) {
      const errLine = `[${new Date().toISOString()}] Calendar create failed (${response.status})`;
      console.log(errLine);
      fs.appendFileSync('gateway.log', errLine + '\n');
      return res.status(response.status).json(data);
    }

    const line = `[${new Date().toISOString()}] Calendar event created: ${eventBody.summary} (id ${data.id})`;
    console.log(line);
    fs.appendFileSync('gateway.log', line + '\n');
    res.json(data);
  } catch (err) {
    console.error('Calendar proxy error:', err.message);
    res.status(500).json({ error: 'Gateway failed to reach Google Calendar' });
  }
});

// Route 3: update existing Google Calendar event
app.patch('/calendar/events/:eventId', async (req, res) => {
  const { accessToken, eventBody } = req.body;
  const { eventId } = req.params;

  try {
    const response = await fetch(`${GOOGLE_CALENDAR_API}/${eventId}`, {
      method: 'PATCH',
      headers: {
        'Authorization': `Bearer ${accessToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify(eventBody),
    });

    const data = await response.json();
    if (!response.ok) {
      return res.status(response.status).json(data);
    }

    const line = `[${new Date().toISOString()}] Calendar event updated: ${eventId}`;
    console.log(line);
    fs.appendFileSync('gateway.log', line + '\n');
    res.json(data);
  } catch (err) {
    console.error('Calendar update error:', err.message);
    res.status(500).json({ error: 'Gateway failed to update Google Calendar event' });
  }
});

// Route 4: delete Google Calendar event
app.delete('/calendar/events/:eventId', async (req, res) => {
  const { accessToken } = req.body;
  const { eventId } = req.params;

  try {
    const response = await fetch(`${GOOGLE_CALENDAR_API}/${eventId}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${accessToken}`,
        'Accept': 'application/json',
      },
    });

    if (!response.ok && response.status !== 404 && response.status !== 410) {
      const data = await response.text();
      return res.status(response.status).send(data);
    }

    const line = `[${new Date().toISOString()}] Calendar event deleted: ${eventId}`;
    console.log(line);
    fs.appendFileSync('gateway.log', line + '\n');
    res.status(response.status).send();
  } catch (err) {
    console.error('Calendar delete error:', err.message);
    res.status(500).json({ error: 'Gateway failed to delete Google Calendar event' });
  }
});

// Bind to localhost only so nothing outside your machine can reach it
app.listen(3000, '127.0.0.1', () => {
  console.log('Gateway running on http://127.0.0.1:3000');
});
