document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.remove("loading");
  const sidebar = document.getElementById("sidebar");
  const toggleButton = document.getElementById("sidebarToggle");
  const overlay = document.getElementById("sidebarOverlay");

  const isMobile = () => window.innerWidth < 992;

  // === Left Sidebar Toggle ===
  toggleButton.addEventListener("click", () => {
    if (isMobile()) {
      sidebar.classList.toggle("open");
      overlay.classList.toggle("active");
    } else {
      sidebar.classList.toggle("collapsed");
      initTooltips(); // Re-init tooltips after DOM change
    }
  });

  // === Right Sidebar Toggle ===
  const rightSidebar = document.getElementById("rightSidebar");
  const rightSidebarToggle = document.getElementById("rightSidebarToggle");

  rightSidebarToggle.addEventListener("click", () => {
    if (window.innerWidth < 992) {
      rightSidebar.classList.toggle("open");
    } else {
      rightSidebar.classList.toggle("collapsed");
    }
  });

  // === Collapse right sidebar when dropdowns open ===
  const notifDropdown = document.getElementById("notifDropdown");
  const avatarDropdown = document.getElementById("avatarDropdown");

  [notifDropdown, avatarDropdown].forEach(btn => {
    if (btn) {
      btn.addEventListener("show.bs.dropdown", () => {
        if (!isMobile() && !rightSidebar.classList.contains("collapsed")) {
          rightSidebar.classList.add("collapsed");
        }
      });
    }
  });

  // === Overlay click closes sidebar on mobile ===
  overlay.addEventListener("click", () => {
    sidebar.classList.remove("open");
    overlay.classList.remove("active");
  });

  // === Reset sidebar on window resize ===
  window.addEventListener("resize", () => {
    if (!isMobile()) {
      sidebar.classList.remove("open");
      overlay.classList.remove("active");
    }
  });

  // === Initialize Bootstrap Tooltips ===
  function initTooltips() {
    const tooltipTriggerList = [].slice.call(
      document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
  }
  initTooltips();

  // ====== Calendar Section ======
  const calendarEl = document.getElementById("calendar");

  const sessions = (() => {
    if (Array.isArray(window.upcomingSessions)) return window.upcomingSessions;

    const dataEl = document.getElementById("upcomingSessionsData");
    const raw = dataEl?.dataset?.sessions;
    if (raw) {
      try {
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed : [];
      } catch (_) {
        return [];
      }
    }

    return [];
  })();

  window.upcomingSessions = sessions;

  let currentMonth = new Date().getMonth();
  let currentYear = new Date().getFullYear();

  function renderCalendar(month = currentMonth, year = currentYear) {
    const today = new Date();
    const firstDayOfMonth = new Date(year, month, 1).getDay(); // 0 = Sunday
    const lastDateOfMonth = new Date(year, month + 1, 0).getDate();
    const lastDatePrevMonth = new Date(year, month, 0).getDate();

    const weekdays = ["SU", "MO", "TU", "WE", "TH", "FR", "SA"];
    const monthName = new Date(year, month, 1).toLocaleString("default", { month: "long" });

    let html = `
      <div class="calendar-header d-flex justify-content-between align-items-center mb-1">
        <button class="btn btn-sm btn-outline-primary" id="prevMonth">&lt;</button>
        <span class="fw-semibold month-year">${monthName} ${year}</span>
        <button class="btn btn-sm btn-outline-primary" id="nextMonth">&gt;</button>
      </div>
      <div class="calendar-weekdays">`;

    weekdays.forEach(d => html += `<div>${d}</div>`);
    html += `</div><div class="calendar-dates">`;

    // === Previous month's trailing days ===
    for (let i = firstDayOfMonth - 1; i >= 0; i--) {
      const dateNum = lastDatePrevMonth - i;
      html += `<div class="calendar-day text-muted">${dateNum}</div>`;
    }

    // === Current month days ===
    for (let d = 1; d <= lastDateOfMonth; d++) {
      const dateObj = new Date(year, month, d);
      const dateStr = `${year}-${String(month + 1).padStart(2, "0")}-${String(d).padStart(2, "0")}`;
      const session = sessions.find(s => s.date === dateStr);

      const isToday = dateObj.toDateString() === today.toDateString();
      const classes = ["calendar-day"];
      if (isToday) classes.push("is-today");
      if (session) classes.push("upcoming");

      const tooltip = session ? ` data-tooltip="${session.title}"` : "";
      html += `<div class="${classes.join(" ")}"${tooltip}>${d}</div>`;
    }

    // === Next month's leading days (fill 6-week grid) ===
    const totalCells = firstDayOfMonth + lastDateOfMonth;
    const nextDays = 42 - totalCells; // always show 6 rows (6x7 = 42 days)
    for (let i = 1; i <= nextDays; i++) {
      html += `<div class="calendar-day text-muted">${i}</div>`;
    }

    html += `</div>`;
    calendarEl.innerHTML = html;

    // === Month navigation ===
    document.getElementById("prevMonth").addEventListener("click", () => {
      currentMonth--;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
      }
      renderCalendar(currentMonth, currentYear);
    });

    document.getElementById("nextMonth").addEventListener("click", () => {
      currentMonth++;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
      }
      renderCalendar(currentMonth, currentYear);
    });
  }

  renderCalendar();
});

document.addEventListener("DOMContentLoaded", () => {
  const toggleButtons = document.querySelectorAll(".toggle-contact-btn");

  toggleButtons.forEach(btn => {
    const collapseEl = document.querySelector(btn.dataset.bsTarget);

    collapseEl.addEventListener("show.bs.collapse", () => {
      btn.textContent = "Hide";
    });

    collapseEl.addEventListener("hide.bs.collapse", () => {
      btn.textContent = "Show";
    });
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("toggleGoalsList");
  
  // Select ALL goals that are currently hidden
  const hiddenGoals = document.querySelectorAll("#goalsList .hidden-goal");

  // Only proceed if the toggle button and hidden goals exist
  if (toggleBtn && hiddenGoals.length > 0) {
    toggleBtn.addEventListener("click", () => {
      let isShowingAll = toggleBtn.textContent.includes("Less");

      // Loop through all hidden goals and toggle the 'show-goal' class
      hiddenGoals.forEach(goal => {
        // We use the 'show-goal' class here to override 'display: none'
        goal.classList.toggle('show-goal');
      });

      // Update the button text based on the current state
      if (isShowingAll) {
        toggleBtn.textContent = "Show All";
      } else {
        toggleBtn.textContent = "Show Less";
      }
    });
  }
});

