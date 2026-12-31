<?php

declare(strict_types=1);

require __DIR__ . '/auth_guard.php';
$adminUser = require_login();
$roleLabels = [
    'super_admin' => 'Super Admin',
    'sales_billing' => 'Sales & Billing',
    'technician' => 'Technician',
];
$roleLabel = $roleLabels[$adminUser['role']] ?? 'Team Member';
if ($adminUser['role'] === 'technician' && !empty($adminUser['assigned_zone'])) {
    $roleLabel .= ' — ' . $adminUser['assigned_zone'];
}
$isTechnician = $adminUser['role'] === 'technician';
$canTriage = can_access('inquiry_triage');
$canAssignTechnicians = can_access('assign_technicians');
$canUpdateFieldJobs = can_access('update_field_jobs');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101a35">
  <meta name="robots" content="noindex, nofollow">
  <title>Team Workspace | Coregrazer Technologies</title>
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
    .top-actions form { margin: 0; }
    .role-badge { border: 1px solid rgba(255,255,255,.22); border-radius: 999px; padding: 5px 9px; color: #d4e2ff; font-size: .68rem; font-weight: 800; text-transform: capitalize; }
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
    .job-controls, .assignment-controls { display: grid; gap: 7px; margin-top: 10px; }
    .job-controls select, .job-controls textarea, .assignment-controls select { width: 100%; min-height: 37px; border: 1px solid var(--line); border-radius: 9px; padding: 8px 9px; background: white; color: var(--ink); font: inherit; font-size: .75rem; }
    .job-controls textarea { min-height: 74px; resize: vertical; }
    .job-controls button, .assignment-controls button { min-height: 34px; border: 0; border-radius: 9px; padding: 0 10px; background: #e8edff; color: #354fb5; font-size: .72rem; font-weight: 750; cursor: pointer; }
    .record-meta { margin-top: 7px; color: var(--muted); font-size: .72rem; line-height: 1.5; white-space: pre-wrap; overflow-wrap: anywhere; }
    .record-meta strong { color: var(--ink); }
    .status-pill { display: inline-flex; width: fit-content; align-items: center; border-radius: 999px; padding: 4px 9px; background: #f1f3f8; color: #59647a; font-size: .65rem; font-weight: 800; text-transform: capitalize; }
    .status-pill.pending { background: #fff3d8; color: var(--amber); }
    .status-pill.contacted { background: #e8edff; color: #354fb5; }
    .status-pill.completed { background: #e9f5e4; color: var(--green); }
    .empty { padding: 24px 20px; color: var(--muted); font-size: .84rem; text-align: center; }
    .notice { margin: 14px 0; border-radius: 11px; padding: 12px 14px; background: #fff3f3; color: var(--red); font-size: .82rem; }
    [hidden] { display: none !important; }
    :focus-visible { outline: 3px solid #9aabfa; outline-offset: 3px; }
    @media (max-width: 900px) { .record { grid-template-columns: 1fr 1fr; gap: 14px; } .record-status { grid-column: 2; grid-row: 1 / span 2; } .record-context { grid-column: 1 / -1; } }
    @media (max-width: 560px) { .topbar-inner { min-height: 64px; padding-inline: 16px; } .top-actions { gap: 9px; font-size: .7rem; } .top-actions button { padding: 7px 10px; } main { width: calc(100% - 28px); margin-top: 25px; } .page-heading { align-items: flex-start; flex-direction: column; } .summary-grid { gap: 8px; } .summary-card { padding: 13px; } .summary-card strong { font-size: 1.5rem; } .summary-card span { font-size: .68rem; } .section-head { padding: 15px; } .record { grid-template-columns: 1fr auto; gap: 10px; padding: 15px; } .record-main { grid-column: 1; } .record-status { grid-column: 2; grid-row: 1 / span 2; min-width: 125px; } .record-contact { grid-column: 1; } .record-context { grid-column: 1 / -1; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="networking.php"><span class="brand-mark" aria-hidden="true">C</span><span>Coregrazer<small>Team workspace</small></span></a>
      <div class="top-actions">
        <span id="account-name"><?= htmlspecialchars((string) $adminUser['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="role-badge"><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?></span>
        <form method="post" action="logout.php">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(auth_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
          <button type="submit">Sign out</button>
        </form>
      </div>
    </div>
  </header>

  <main id="dashboard-view">
    <div class="page-heading">
      <div><p class="eyebrow">Your team workspace</p><h1><?= $isTechnician ? 'My Field Installations' : 'Customer requests' ?></h1><p><?= $isTechnician ? 'Review your assigned and zone-matched field jobs, then save installation progress and notes.' : 'Review service requests and gear orders, then update each one as your team follows through.' ?></p></div>
    </div>
    <?php if (!$isTechnician): ?>
    <div class="summary-grid" id="summary-grid" aria-live="polite"></div>
    <?php endif; ?>
    <p class="notice" id="dashboard-error" role="alert" hidden></p>
    <section class="section-card" aria-labelledby="inquiries-heading">
      <div class="section-head"><h2 id="inquiries-heading"><?= $isTechnician ? 'Field jobs' : 'Service requests' ?></h2><span id="inquiry-count"></span></div>
      <div class="records" id="inquiry-records" aria-live="polite"></div>
    </section>
    <?php if (!$isTechnician): ?>
    <section class="section-card" aria-labelledby="orders-heading">
      <div class="section-head"><h2 id="orders-heading">Gear orders</h2><span id="order-count"></span></div>
      <div class="records" id="order-records" aria-live="polite"></div>
    </section>
    <?php endif; ?>
  </main>

  <script>
    (function () {
      "use strict";
      const state = { csrfToken: "", technicians: [] };
      const currentRole = <?= json_encode($adminUser['role'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
      const canTriage = <?= $canTriage ? 'true' : 'false' ?>;
      const canAssignTechnicians = <?= $canAssignTechnicians ? 'true' : 'false' ?>;
      const canUpdateFieldJobs = <?= $canUpdateFieldJobs ? 'true' : 'false' ?>;
      const canVerifyPayments = <?= can_access('verify_payments') ? 'true' : 'false' ?>;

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
          throw new Error("We could not read the server's reply. Please try again.");
        }
        if (!response.ok) {
          const failure = new Error(payload.error || "We could not complete that just now. Please try again.");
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
          '<select class="general-status-select" aria-label="Choose a status"><option value="">Choose a status…</option>' + options + '</select>' +
          '<button type="button" data-update="' + escapeHtml(action) + '" data-id="' + escapeHtml(id) + '">Save update</button></div>';
      }

      function jobControls(item, recordType, technicianMode) {
        if (!canUpdateFieldJobs) return "";
        const statuses = technicianMode
          ? ["Scheduled", "In Progress", "Installed / Completed"]
          : ["Pending", "Scheduled", "In Progress", "Installed / Completed", "Cancelled"];
        const hasCurrentStatus = statuses.indexOf(item.job_status) !== -1;
        const options = statuses.map(function (status) {
          return '<option value="' + escapeHtml(status) + '"' + (status === item.job_status ? " selected" : "") + ">" + escapeHtml(status) + "</option>";
        }).join("");
        return '<div class="job-controls">' +
          '<select class="job-status-select" aria-label="Field job status">' +
          (hasCurrentStatus ? "" : '<option value="" selected>Choose a field status</option>') + options + '</select>' +
          '<textarea class="technician-notes" maxlength="5000" aria-label="Technician field notes" placeholder="Field notes (cable meters, splitter details, etc.)">' + escapeHtml(item.technician_notes || "") + '</textarea>' +
          '<button type="button" data-job-update data-id="' + escapeHtml(item.id) + '" data-record-type="' + recordType + '">Save field update</button></div>';
      }

      function assignmentControls(item, recordType) {
        if (!canAssignTechnicians) return "";
        const options = ['<option value="">Unassigned</option>'].concat(state.technicians.map(function (technician) {
          const selected = String(technician.id) === String(item.assigned_technician_id || "");
          return '<option value="' + escapeHtml(technician.id) + '"' + (selected ? " selected" : "") + ">" +
            escapeHtml(technician.full_name) + (technician.assigned_zone ? " — " + escapeHtml(technician.assigned_zone) : "") + "</option>";
        })).join("");
        return '<div class="assignment-controls"><select class="technician-select" aria-label="Assign technician">' + options + '</select>' +
          '<button type="button" data-assign-tech data-id="' + escapeHtml(item.id) + '" data-record-type="' + recordType + '">Save assignment</button></div>';
      }

      function renderInquiries(inquiries) {
        const inquiryTotal = inquiries.length + (inquiries.length === 200 ? "+" : "");
        document.getElementById("inquiry-count").textContent = inquiryTotal + (inquiries.length === 1 ? " recent request" : " recent requests");
        const records = document.getElementById("inquiry-records");
        if (!inquiries.length) {
          records.innerHTML = '<div class="empty">No service requests yet. New customer requests will show up here.</div>';
          return;
        }
        records.innerHTML = inquiries.map(function (item) {
          const service = String(item.service_type || "").replace(/_/g, " ");
          const packageName = item.package_name ? " · " + item.package_name : "";
          if (currentRole === "technician") {
            const zone = [item.coverage_area, item.area].filter(Boolean).join(" · ") || "No location shared";
            const phoneDigits = String(item.phone || "").replace(/\D/g, "");
            const whatsapp = phoneDigits ? ' · <a href="https://wa.me/' + escapeHtml(phoneDigits) + '" target="_blank" rel="noopener">WhatsApp</a>' : "";
            return '<article class="record"><div class="record-main"><strong>' + escapeHtml(item.customer_name) + '</strong><small>' +
              escapeHtml(service + packageName) + '</small><small>' + escapeHtml(dateLabel(item.created_at)) + '</small></div>' +
              '<div class="record-contact"><a href="tel:' + escapeHtml(item.phone) + '">' + escapeHtml(item.phone) + '</a>' + whatsapp + '</div>' +
              '<div class="record-context"><div><strong>Zone / neighborhood:</strong> ' + escapeHtml(zone) + '</div>' +
              '<div class="record-meta"><strong>Router:</strong> ' + escapeHtml(item.installation_option || "N/A") + '</div>' +
              '<div class="record-meta"><strong>Job status:</strong> ' + escapeHtml(item.job_status || "Pending") + '</div></div>' +
              jobControls(item, "inquiry", true) + "</article>";
          }
          const message = item.message ? '<details><summary>Read customer note</summary><p>' + escapeHtml(item.message) + "</p></details>" : "";
          const mpesa = item.mpesa_reference ? '<small>M-PESA code: ' + escapeHtml(item.mpesa_reference) + "</small>" : "";
          const location = [item.coverage_area, item.area].filter(Boolean).join(" · ") || item.location || "No location shared";
          const savedNotes = currentRole === "super_admin" && item.technician_notes
            ? '<details><summary>View technician field notes</summary><p>' + escapeHtml(item.technician_notes) + "</p></details>"
            : "";
          return '<article class="record"><div class="record-main"><strong>' + escapeHtml(item.customer_name) + '</strong><small>' + escapeHtml(service) + escapeHtml(packageName) + '</small><small>' + escapeHtml(dateLabel(item.created_at)) + '</small></div>' +
            '<div class="record-contact"><a href="tel:' + escapeHtml(item.phone) + '">' + escapeHtml(item.phone) + '</a>' + (item.email ? '<small><a href="mailto:' + escapeHtml(item.email) + '">' + escapeHtml(item.email) + "</a></small>" : "") + '</div>' +
            '<div class="record-context">' + escapeHtml(location) + mpesa + message + savedNotes +
            '<div class="record-meta"><strong>Field job:</strong> ' + escapeHtml(item.job_status || "Pending") +
            (item.technician_name ? " — " + escapeHtml(item.technician_name) : "") + "</div>" +
            assignmentControls(item, "inquiry") + jobControls(item, "inquiry", false) + "</div>" +
            (canTriage ? statusSelect(item.status, item.id, "update_inquiry") : "") + "</article>";
        }).join("");
      }

      function renderOrders(orders) {
        const orderTotal = orders.length + (orders.length === 200 ? "+" : "");
        document.getElementById("order-count").textContent = orderTotal + (orders.length === 1 ? " recent order" : " recent orders");
        const records = document.getElementById("order-records");
        if (!orders.length) {
          records.innerHTML = '<div class="empty">No gear orders yet. Orders will appear here as customers check out.</div>';
          return;
        }
        records.innerHTML = orders.map(function (item) {
          const products = Array.isArray(item.items) ? item.items.map(function (product) {
            return escapeHtml(product.name) + " × " + escapeHtml(product.quantity);
          }).join(", ") : "";
          const notes = item.notes ? '<details><summary>Read order notes</summary><p>' + escapeHtml(item.notes) + "</p></details>" : "";
          const paymentMethod = item.payment_method === "mpesa" ? "M-PESA Send Money" : "Pay on Delivery / Installation";
          const payment = '<small>Payment: ' + escapeHtml(paymentMethod) + "</small>";
          const mpesa = item.mpesa_reference ? '<small>M-PESA code: ' + escapeHtml(item.mpesa_reference) + "</small>" : "";
          const delivery = [item.coverage_area, item.delivery_address].filter(Boolean).join(" — ") || item.delivery_location;
          const paymentStatuses = ["Verified Paid", "Invalid Code", "Unpaid / Pay on Delivery"];
          const paymentOptions = paymentStatuses.map(function (status) {
            return '<option value="' + escapeHtml(status) + '"' + (item.payment_status === status ? " selected" : "") + ">" + escapeHtml(status) + "</option>";
          }).join("");
          const paymentControl = canVerifyPayments
            ? '<div class="record-status"><select class="payment-status-select" aria-label="Payment verification status">' +
              (paymentStatuses.indexOf(item.payment_status) === -1 ? '<option value="" selected>Choose payment status</option>' : "") + paymentOptions + '</select>' +
              '<button type="button" data-payment-update data-id="' + escapeHtml(item.id) + '">Save payment status</button></div>'
            : "";
          const savedJobNotes = currentRole === "super_admin" && item.technician_notes
            ? '<details><summary>View technician field notes</summary><p>' + escapeHtml(item.technician_notes) + "</p></details>"
            : "";
          return '<article class="record"><div class="record-main"><strong>' + escapeHtml(item.customer_name) + '</strong><small>' + escapeHtml(item.order_reference) + '</small><small>' + escapeHtml(dateLabel(item.created_at)) + '</small></div>' +
            '<div class="record-contact"><a href="tel:' + escapeHtml(item.phone) + '">' + escapeHtml(item.phone) + '</a>' + (item.email ? '<small><a href="mailto:' + escapeHtml(item.email) + '">' + escapeHtml(item.email) + "</a></small>" : "") + '</div>' +
            '<div class="record-context">' + escapeHtml(delivery || "No delivery details shared") + payment + mpesa + (products ? "<small>" + products + "</small>" : "") + notes +
            '<div class="record-meta"><strong>Field job:</strong> ' + escapeHtml(item.job_status || "Pending") +
            (item.technician_name ? " — " + escapeHtml(item.technician_name) : "") + "</div>" + savedJobNotes + "</div>" +
            assignmentControls(item, "order") + jobControls(item, "order", false) +
            (canTriage ? statusSelect(item.status, item.id, "update_order") : "") + paymentControl + "</article>";
        }).join("");
      }

      function renderDashboard(data) {
        const inquiries = data.inquiries || [];
        const orders = data.orders || [];
        state.technicians = data.technicians || [];
        const pending = inquiries.filter(function (item) { return item.status === "pending"; }).length +
          orders.filter(function (item) { return item.status === "pending"; }).length;
        const summary = document.getElementById("summary-grid");
        if (summary) {
          summary.innerHTML =
            '<div class="summary-card"><span>Awaiting follow-up</span><strong>' + pending + "</strong></div>" +
            '<div class="summary-card"><span>Service requests</span><strong>' + inquiries.length + (inquiries.length === 200 ? "+" : "") + "</strong></div>" +
            '<div class="summary-card"><span>Gear orders</span><strong>' + orders.length + (orders.length === 200 ? "+" : "") + "</strong></div>";
        }
        renderInquiries(inquiries);
        if (document.getElementById("order-records")) renderOrders(orders);
      }

      async function loadDashboard() {
        try {
          const result = await apiRequest();
          state.csrfToken = result.csrf_token;
          document.getElementById("dashboard-error").hidden = true;
          renderDashboard(result.data);
        } catch (error) {
          if (error.status === 401) {
            window.location.replace("login.php");
            return;
          }
          document.getElementById("dashboard-error").textContent = error.message;
          document.getElementById("dashboard-error").hidden = false;
        }
      }

      document.addEventListener("click", async function (event) {
        const button = event.target.closest("[data-update], [data-assign-tech], [data-job-update], [data-payment-update]");
        if (!button) return;
        const record = button.closest(".record");
        let requestBody = { id: button.dataset.id, csrf_token: state.csrfToken };
        if (button.hasAttribute("data-update")) {
          requestBody.action = button.dataset.update;
          requestBody.status = record.querySelector(".general-status-select").value;
          if (!requestBody.status) {
            document.getElementById("dashboard-error").textContent = "Choose a status before saving this update.";
            document.getElementById("dashboard-error").hidden = false;
            return;
          }
        } else if (button.hasAttribute("data-assign-tech")) {
          requestBody.action = "assign_technician";
          requestBody.record_type = button.dataset.recordType;
          requestBody.assigned_technician_id = record.querySelector(".technician-select").value;
        } else if (button.hasAttribute("data-job-update")) {
          requestBody.action = "update_job";
          requestBody.record_type = button.dataset.recordType;
          requestBody.job_status = record.querySelector(".job-status-select").value;
          requestBody.technician_notes = record.querySelector(".technician-notes").value;
          if (!requestBody.job_status) {
            document.getElementById("dashboard-error").textContent = "Choose a field job status before saving.";
            document.getElementById("dashboard-error").hidden = false;
            return;
          }
        } else {
          requestBody.action = "update_payment_status";
          requestBody.payment_status = record.querySelector(".payment-status-select").value;
          if (!requestBody.payment_status) {
            document.getElementById("dashboard-error").textContent = "Choose a payment status before saving.";
            document.getElementById("dashboard-error").hidden = false;
            return;
          }
        }
        button.disabled = true;
        try {
          await apiRequest({
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify(requestBody)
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
