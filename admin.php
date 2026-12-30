<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101a35">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin | Coregrazer Technologies</title>
  <style>
    :root { color-scheme: light; --ink: #17213a; --muted: #64708a; --navy: #101a35; --blue: #3058e8; --paper: #f5f7fb; --line: #e4e8f0; --green: #2f731e; --amber: #92610c; --red: #a13737; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    * { box-sizing: border-box; }
    body { min-height: 100vh; margin: 0; background: var(--paper); color: var(--ink); }
    button, input, select { font: inherit; }
    button, a { -webkit-tap-highlight-color: transparent; }
    a { color: inherit; text-decoration: none; }
    .topbar { background: var(--navy); color: white; }
    .topbar-inner { display: flex; max-width: 1220px; min-height: 72px; align-items: center; justify-content: space-between; gap: 18px; margin: 0 auto; padding: 0 24px; }
    .brand { display: flex; align-items: center; gap: 10px; font-size: .97rem; font-weight: 850; letter-spacing: -.03em; }
    .brand-mark { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 12px; background: var(--blue); color: white; font-size: 1.15rem; }
    .brand small { display: block; color: #b6bfd5; font-size: .6rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; }
    .top-actions { display: flex; align-items: center; gap: 17px; color: #cbd1e0; font-size: .8rem; }
    .top-actions button { border: 1px solid rgba(255,255,255,.25); border-radius: 999px; padding: 8px 13px; background: transparent; color: white; font-weight: 700; cursor: pointer; }
    .top-actions button:hover { background: rgba(255,255,255,.1); }
    main { width: min(1220px, calc(100% - 48px)); margin: 38px auto 60px; }
    .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 24px; }
    .eyebrow { margin: 0 0 8px; color: var(--blue); font-size: .7rem; font-weight: 850; letter-spacing: .14em; text-transform: uppercase; }
    h1 { margin: 0; font-size: clamp(2rem, 4vw, 2.8rem); line-height: 1.06; letter-spacing: -.06em; }
    .page-heading p:last-child { margin: 9px 0 0; color: var(--muted); font-size: .88rem; }
    .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin: 22px 0 28px; }
    .summary-card { border: 1px solid var(--line); border-radius: 16px; padding: 18px 20px; background: white; }
    .summary-card span { display: block; color: var(--muted); font-size: .78rem; font-weight: 650; }
    .summary-card strong { display: block; margin-top: 5px; font-size: 1.8rem; letter-spacing: -.05em; }
    .section-card { margin-top: 20px; border: 1px solid var(--line); border-radius: 17px; background: white; }
    .section-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; border-bottom: 1px solid var(--line); padding: 18px 20px; }
    .section-head h2 { margin: 0; font-size: 1.02rem; letter-spacing: -.025em; }
    .section-head span { color: var(--muted); font-size: .75rem; }
    .records { display: grid; }
    .record { display: grid; align-items: start; grid-template-columns: minmax(155px, 1.1fr) minmax(150px, 1fr) minmax(190px, 1.3fr) minmax(160px, .9fr); gap: 20px; border-bottom: 1px solid var(--line); padding: 17px 20px; }
    .record:last-child { border-bottom: 0; }
    .record-main strong { display: block; font-size: .84rem; }
    .record-main small, .record-contact small, .record-context small { display: block; margin-top: 4px; color: var(--muted); font-size: .72rem; overflow-wrap: anywhere; }
    .record-contact { font-size: .77rem; }
    .record-context { color: #3d4963; font-size: .77rem; }
    .record-context details { margin-top: 6px; color: var(--blue); font-size: .72rem; }
    .record-context summary { width: fit-content; cursor: pointer; }
    .record-context details p { margin: 6px 0; color: var(--muted); line-height: 1.5; white-space: pre-wrap; overflow-wrap: anywhere; }
    .record-status { display: grid; gap: 7px; }
    .record-status select { width: 100%; min-height: 37px; border: 1px solid var(--line); border-radius: 9px; padding: 0 9px; background: white; color: var(--ink); font-size: .75rem; }
    .record-status button, .primary-button { min-height: 37px; border: 0; border-radius: 9px; padding: 0 12px; background: var(--blue); color: white; font-size: .75rem; font-weight: 750; cursor: pointer; }
    .record-status button:hover, .primary-button:hover { background: #2445c7; }
    .record-status button:disabled, .primary-button:disabled { opacity: .6; cursor: wait; }
    .status-pill { display: inline-flex; width: fit-content; align-items: center; border-radius: 999px; padding: 4px 9px; background: #f1f3f8; color: #59647a; font-size: .65rem; font-weight: 800; text-transform: capitalize; }
    .status-pill.pending { background: #fff3d8; color: var(--amber); }
    .status-pill.contacted { background: #e8edff; color: #354fb5; }
    .status-pill.completed { background: #e9f5e4; color: var(--green); }
    .empty { padding: 24px 20px; color: var(--muted); font-size: .84rem; text-align: center; }
    .notice { margin: 14px 0; border-radius: 11px; padding: 12px 14px; background: #fff3f3; color: var(--red); font-size: .82rem; }
    .login-wrap { display: grid; min-height: calc(100vh - 72px); place-items: center; padding: 35px 18px; }
    .login-card { width: min(420px, 100%); border: 1px solid var(--line); border-radius: 20px; padding: 29px; background: white; box-shadow: 0 18px 60px rgba(22, 38, 82, .09); }
    .login-card h1 { font-size: 1.8rem; }
    .login-card > p { margin: 9px 0 23px; color: var(--muted); font-size: .85rem; }
    .field { display: grid; gap: 6px; margin: 14px 0; }
    .field label { color: #39445f; font-size: .76rem; font-weight: 750; }
    .field input { min-height: 45px; border: 1px solid #dfe3ed; border-radius: 10px; padding: 10px 12px; }
    .primary-button { width: 100%; min-height: 45px; margin-top: 7px; font-size: .84rem; }
    .login-status { min-height: 20px; margin: 11px 0 0; color: var(--red); font-size: .8rem; }
    .login-footer { margin-top: 17px; color: var(--muted); font-size: .72rem; text-align: center; }
    .login-footer a { color: var(--blue); font-weight: 700; }
    [hidden] { display: none !important; }
    :focus-visible { outline: 3px solid #9aabfa; outline-offset: 3px; }
    @media (max-width: 900px) { .record { grid-template-columns: 1fr 1fr; gap: 14px; } .record-status { grid-column: 2; grid-row: 1 / span 2; } .record-context { grid-column: 1 / -1; } }
    @media (max-width: 560px) { .topbar-inner { min-height: 64px; padding-inline: 16px; } .top-actions { gap: 9px; font-size: .7rem; } .top-actions button { padding: 7px 10px; } main { width: calc(100% - 28px); margin-top: 25px; } .page-heading { align-items: flex-start; flex-direction: column; } .summary-grid { gap: 8px; } .summary-card { padding: 13px; } .summary-card strong { font-size: 1.5rem; } .summary-card span { font-size: .68rem; } .section-head { padding: 15px; } .record { grid-template-columns: 1fr auto; gap: 10px; padding: 15px; } .record-main { grid-column: 1; } .record-status { grid-column: 2; grid-row: 1 / span 2; min-width: 125px; } .record-contact { grid-column: 1; } .record-context { grid-column: 1 / -1; } .login-card { padding: 23px; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="networking.php"><span class="brand-mark" aria-hidden="true">C</span><span>Coregrazer<small>Admin console</small></span></a>
      <div class="top-actions" id="account-actions" hidden>
        <span id="account-name"></span>
        <button type="button" id="logout-button">Sign out</button>
      </div>
    </div>
  </header>

  <section class="login-wrap" id="login-view">
    <form class="login-card" id="login-form">
      <p class="eyebrow">Team access</p>
      <h1>Welcome back.</h1>
      <p>Sign in to review customer requests and product inquiries.</p>
      <div class="field"><label for="login-email">Work email</label><input id="login-email" name="email" type="email" autocomplete="username" maxlength="190" required></div>
      <div class="field"><label for="login-password">Password</label><input id="login-password" name="password" type="password" autocomplete="current-password" maxlength="255" required></div>
      <button class="primary-button" id="login-submit" type="submit">Sign in</button>
      <p class="login-status" id="login-status" role="status" aria-live="polite"></p>
      <div class="login-footer"><a href="networking.php">← Back to the website</a></div>
    </form>
  </section>

  <main id="dashboard-view" hidden>
    <div class="page-heading">
      <div><p class="eyebrow">Coregrazer team</p><h1>Request queue</h1><p>Review incoming service requests and product orders, then keep their status up to date.</p></div>
    </div>
    <div class="summary-grid" id="summary-grid" aria-live="polite"></div>
    <p class="notice" id="dashboard-error" role="alert" hidden></p>
    <section class="section-card" aria-labelledby="inquiries-heading">
      <div class="section-head"><h2 id="inquiries-heading">Service inquiries</h2><span id="inquiry-count"></span></div>
      <div class="records" id="inquiry-records" aria-live="polite"></div>
    </section>
    <section class="section-card" aria-labelledby="orders-heading">
      <div class="section-head"><h2 id="orders-heading">Product orders</h2><span id="order-count"></span></div>
      <div class="records" id="order-records" aria-live="polite"></div>
    </section>
  </main>

  <script>
    (function () {
      "use strict";
      const state = { csrfToken: "", user: null };
      const loginView = document.getElementById("login-view");
      const dashboardView = document.getElementById("dashboard-view");
      const loginForm = document.getElementById("login-form");
      const loginStatus = document.getElementById("login-status");

      function escapeHtml(value) {
        return String(value == null ? "" : value).replace(/[&<>"']/g, function (character) {
          return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[character];
        });
      }

      function dateLabel(value) {
        const date = new Date(String(value).replace(" ", "T"));
        return Number.isNaN(date.getTime()) ? String(value || "") : new Intl.DateTimeFormat("en-KE", { dateStyle: "medium", timeStyle: "short" }).format(date);
      }

      async function apiRequest(options) {
        const response = await fetch("api/admin.php", options || { headers: { "Accept": "application/json" } });
        let payload;
        try {
          payload = await response.json();
        } catch (error) {
          throw new Error("The server returned an unreadable response.");
        }
        if (!response.ok) {
          const failure = new Error(payload.error || "Something went wrong. Please try again.");
          failure.status = response.status;
          throw failure;
        }
        return payload;
      }

      function statusSelect(status, id, action) {
        const options = ["pending", "contacted", "completed"].map(function (item) {
          return '<option value="' + item + '"' + (item === status ? " selected" : "") + ">" + item[0].toUpperCase() + item.slice(1) + "</option>";
        }).join("");
        return '<div class="record-status"><span class="status-pill ' + escapeHtml(status) + '">' + escapeHtml(status) + '</span>' +
          '<select aria-label="Change status"><option value="">Change status…</option>' + options + '</select>' +
          '<button type="button" data-update="' + escapeHtml(action) + '" data-id="' + escapeHtml(id) + '">Save status</button></div>';
      }

      function renderInquiries(inquiries) {
        document.getElementById("inquiry-count").textContent = inquiries.length + (inquiries.length === 200 ? "+" : "") + " recent";
        const records = document.getElementById("inquiry-records");
        if (!inquiries.length) {
          records.innerHTML = '<div class="empty">No service inquiries yet.</div>';
          return;
        }
        records.innerHTML = inquiries.map(function (item) {
          const service = String(item.service_type || "").replace(/_/g, " ");
          const packageName = item.package_name ? " · " + item.package_name : "";
          const message = item.message ? '<details><summary>View message</summary><p>' + escapeHtml(item.message) + "</p></details>" : "";
          const mpesa = item.mpesa_reference ? '<small>M-PESA code: ' + escapeHtml(item.mpesa_reference) + "</small>" : "";
          const location = [item.coverage_area, item.area].filter(Boolean).join(" · ") || item.location || "Location not provided";
          return '<article class="record"><div class="record-main"><strong>' + escapeHtml(item.customer_name) + '</strong><small>' + escapeHtml(service) + escapeHtml(packageName) + '</small><small>' + escapeHtml(dateLabel(item.created_at)) + '</small></div>' +
            '<div class="record-contact"><a href="tel:' + escapeHtml(item.phone) + '">' + escapeHtml(item.phone) + '</a>' + (item.email ? '<small><a href="mailto:' + escapeHtml(item.email) + '">' + escapeHtml(item.email) + "</a></small>" : "") + '</div>' +
            '<div class="record-context">' + escapeHtml(location) + mpesa + message + "</div>" +
            statusSelect(item.status, item.id, "update_inquiry") + "</article>";
        }).join("");
      }

      function renderOrders(orders) {
        document.getElementById("order-count").textContent = orders.length + (orders.length === 200 ? "+" : "") + " recent";
        const records = document.getElementById("order-records");
        if (!orders.length) {
          records.innerHTML = '<div class="empty">No product orders yet.</div>';
          return;
        }
        records.innerHTML = orders.map(function (item) {
          const products = Array.isArray(item.items) ? item.items.map(function (product) {
            return escapeHtml(product.name) + " × " + escapeHtml(product.quantity);
          }).join(", ") : "";
          const notes = item.notes ? '<details><summary>View notes</summary><p>' + escapeHtml(item.notes) + "</p></details>" : "";
          const paymentMethod = item.payment_method === "mpesa" ? "M-PESA Send Money" : "Pay on Delivery / Installation";
          const payment = '<small>Payment: ' + escapeHtml(paymentMethod) + "</small>";
          const mpesa = item.mpesa_reference ? '<small>M-PESA code: ' + escapeHtml(item.mpesa_reference) + "</small>" : "";
          const delivery = [item.coverage_area, item.delivery_address].filter(Boolean).join(" — ") || item.delivery_location;
          return '<article class="record"><div class="record-main"><strong>' + escapeHtml(item.customer_name) + '</strong><small>' + escapeHtml(item.order_reference) + '</small><small>' + escapeHtml(dateLabel(item.created_at)) + '</small></div>' +
            '<div class="record-contact"><a href="tel:' + escapeHtml(item.phone) + '">' + escapeHtml(item.phone) + '</a>' + (item.email ? '<small><a href="mailto:' + escapeHtml(item.email) + '">' + escapeHtml(item.email) + "</a></small>" : "") + '</div>' +
            '<div class="record-context">' + escapeHtml(delivery || "Delivery area not provided") + payment + mpesa + (products ? "<small>" + products + "</small>" : "") + notes + "</div>" +
            statusSelect(item.status, item.id, "update_order") + "</article>";
        }).join("");
      }

      function renderDashboard(data) {
        const inquiries = data.inquiries || [];
        const orders = data.orders || [];
        const pending = inquiries.filter(function (item) { return item.status === "pending"; }).length +
          orders.filter(function (item) { return item.status === "pending"; }).length;
        document.getElementById("summary-grid").innerHTML =
          '<div class="summary-card"><span>Pending follow-ups</span><strong>' + pending + "</strong></div>" +
          '<div class="summary-card"><span>Service inquiries</span><strong>' + inquiries.length + (inquiries.length === 200 ? "+" : "") + "</strong></div>" +
          '<div class="summary-card"><span>Product orders</span><strong>' + orders.length + (orders.length === 200 ? "+" : "") + "</strong></div>";
        renderInquiries(inquiries);
        renderOrders(orders);
      }

      async function loadDashboard() {
        try {
          const result = await apiRequest();
          state.csrfToken = result.csrf_token;
          state.user = result.user;
          document.getElementById("account-name").textContent = result.user.name + " · " + result.user.role;
          document.getElementById("account-actions").hidden = false;
          loginView.hidden = true;
          dashboardView.hidden = false;
          document.getElementById("dashboard-error").hidden = true;
          renderDashboard(result.data);
        } catch (error) {
          if (error.status !== 401) {
            loginStatus.textContent = error.message;
          }
          loginView.hidden = false;
          dashboardView.hidden = true;
          document.getElementById("account-actions").hidden = true;
        }
      }

      loginForm.addEventListener("submit", async function (event) {
        event.preventDefault();
        const button = document.getElementById("login-submit");
        button.disabled = true;
        loginStatus.textContent = "Signing in…";
        try {
          const result = await apiRequest({
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify(Object.assign({ action: "login" }, Object.fromEntries(new FormData(loginForm).entries())))
          });
          state.csrfToken = result.csrf_token;
          state.user = result.user;
          loginForm.reset();
          loginStatus.textContent = "";
          await loadDashboard();
        } catch (error) {
          loginStatus.textContent = error.message;
        } finally {
          button.disabled = false;
        }
      });

      document.getElementById("logout-button").addEventListener("click", async function () {
        try {
          await apiRequest({
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ action: "logout", csrf_token: state.csrfToken })
          });
          state.csrfToken = "";
          state.user = null;
          loginStatus.textContent = "";
          await loadDashboard();
        } catch (error) {
          document.getElementById("dashboard-error").textContent = error.message;
          document.getElementById("dashboard-error").hidden = false;
        }
      });

      document.addEventListener("click", async function (event) {
        const button = event.target.closest("[data-update]");
        if (!button) return;
        const record = button.closest(".record");
        const status = record.querySelector("select").value;
        if (!status) {
          document.getElementById("dashboard-error").textContent = "Choose a status before saving.";
          document.getElementById("dashboard-error").hidden = false;
          return;
        }
        button.disabled = true;
        try {
          await apiRequest({
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({
              action: button.dataset.update,
              id: button.dataset.id,
              status: status,
              csrf_token: state.csrfToken
            })
          });
          await loadDashboard();
        } catch (error) {
          document.getElementById("dashboard-error").textContent = error.message;
          document.getElementById("dashboard-error").hidden = false;
          button.disabled = false;
        }
      });

      loadDashboard();
    }());
  </script>
</body>
</html>
