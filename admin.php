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
$isSuperAdmin = $adminUser['role'] === 'super_admin';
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
    .workspace-nav { display: flex; gap: 8px; margin-bottom: 22px; border-bottom: 1px solid var(--line); }
    .workspace-nav button { border: 0; border-bottom: 3px solid transparent; padding: 11px 14px; background: transparent; color: var(--muted); font-weight: 750; cursor: pointer; }
    .workspace-nav button[aria-current="page"] { border-bottom-color: var(--blue); color: var(--blue); }
    .staff-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 18px 0; }
    .staff-toolbar h2 { margin: 0; font-size: 1.25rem; }
    .staff-toolbar p { margin: 5px 0 0; color: var(--muted); font-size: .82rem; }
    .permissions-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 18px 0; }
    .permission-card { border: 1px solid var(--line); border-radius: 14px; padding: 15px; background: white; }
    .permission-card h3 { margin: 0 0 7px; font-size: .86rem; }
    .permission-card p { margin: 0; color: var(--muted); font-size: .75rem; line-height: 1.5; }
    .staff-table-wrap { overflow-x: auto; }
    .staff-table { width: 100%; border-collapse: collapse; text-align: left; }
    .staff-table th, .staff-table td { border-bottom: 1px solid var(--line); padding: 12px 14px; vertical-align: middle; font-size: .76rem; }
    .staff-table th { color: var(--muted); font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; }
    .staff-table td small { display: block; margin-top: 3px; color: var(--muted); }
    .staff-actions { display: flex; flex-wrap: wrap; gap: 6px; min-width: 205px; }
    .staff-actions button, .secondary-button { border: 1px solid var(--line); border-radius: 8px; padding: 7px 9px; background: white; color: var(--ink); font-size: .7rem; font-weight: 700; cursor: pointer; }
    .staff-actions button:hover, .secondary-button:hover { border-color: #b8c4f9; background: #f6f7ff; }
    .staff-role, .staff-state { display: inline-flex; border-radius: 999px; padding: 5px 9px; background: #eef1f7; color: #49546c; font-size: .67rem; font-weight: 800; white-space: nowrap; }
    .staff-role.super_admin { background: #e8edff; color: #354fb5; }
    .staff-role.sales_billing { background: #e4f4eb; color: #26663b; }
    .staff-role.technician { background: #fff3d8; color: #92610c; }
    .staff-state.active { background: #e4f4eb; color: #26663b; }
    .staff-state.inactive { background: #fbe9e9; color: #a13737; }
    .staff-modal { position: fixed; z-index: 10; inset: 0; display: grid; place-items: center; padding: 20px; background: rgba(10, 18, 39, .62); }
    .staff-modal[hidden] { display: none; }
    .staff-dialog { width: min(560px, 100%); max-height: calc(100vh - 40px); overflow: auto; border-radius: 18px; padding: 22px; background: white; box-shadow: 0 24px 80px rgba(0,0,0,.25); }
    .staff-dialog-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 15px; margin-bottom: 16px; }
    .staff-dialog-head h2 { margin: 0; font-size: 1.25rem; }
    .staff-dialog-head p { margin: 5px 0 0; color: var(--muted); font-size: .8rem; }
    .staff-form { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; }
    .staff-form label { display: grid; gap: 6px; color: #46516a; font-size: .73rem; font-weight: 750; }
    .staff-form input, .staff-form select { width: 100%; min-height: 40px; border: 1px solid var(--line); border-radius: 9px; padding: 8px 10px; background: white; color: var(--ink); font-size: .82rem; }
    .staff-profile-fields { display: grid; grid-column: 1 / -1; grid-template-columns: 1fr 1fr; gap: 13px; }
    .staff-form .full-width, .staff-form-footer { grid-column: 1 / -1; }
    .staff-form-footer { display: flex; justify-content: flex-end; gap: 8px; margin-top: 4px; }
    .staff-account-name { grid-column: 1 / -1; margin: 0; color: var(--muted); font-size: .82rem; }
    [hidden] { display: none !important; }
    :focus-visible { outline: 3px solid #9aabfa; outline-offset: 3px; }
    @media (max-width: 900px) { .record { grid-template-columns: 1fr 1fr; gap: 14px; } .record-status { grid-column: 2; grid-row: 1 / span 2; } .record-context { grid-column: 1 / -1; } }
    @media (max-width: 700px) { .permissions-grid { grid-template-columns: 1fr; } .staff-toolbar { align-items: flex-start; flex-direction: column; } .staff-form, .staff-profile-fields { grid-template-columns: 1fr; } .staff-form .full-width, .staff-form-footer, .staff-account-name, .staff-profile-fields { grid-column: 1; } }
    @media (max-width: 560px) { .topbar-inner { min-height: 64px; padding-inline: 16px; } .top-actions { gap: 9px; font-size: .7rem; } .top-actions button { padding: 7px 10px; } main { width: calc(100% - 28px); margin-top: 25px; } .page-heading { align-items: flex-start; flex-direction: column; } .summary-grid { gap: 8px; } .summary-card { padding: 13px; } .summary-card strong { font-size: 1.5rem; } .summary-card span { font-size: .68rem; } .section-head { padding: 15px; } .record { grid-template-columns: 1fr auto; gap: 10px; padding: 15px; } .record-main { grid-column: 1; } .record-status { grid-column: 2; grid-row: 1 / span 2; min-width: 125px; } .record-contact { grid-column: 1; } .record-context { grid-column: 1 / -1; } .staff-table th, .staff-table td { padding: 10px; } .staff-dialog { padding: 17px; } }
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
    <?php if ($isSuperAdmin): ?>
    <nav class="workspace-nav" aria-label="Team workspace sections">
      <button type="button" data-workspace-tab="workspace" aria-current="page">Workspace</button>
      <button type="button" data-workspace-tab="staff">Staff &amp; Profiles</button>
    </nav>
    <?php endif; ?>

    <section id="workspace-panel">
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
    </section>

    <?php if ($isSuperAdmin): ?>
    <section id="staff-panel" hidden aria-labelledby="staff-heading">
      <div class="staff-toolbar">
        <div><p class="eyebrow">Administration</p><h2 id="staff-heading">Staff &amp; Access Profiles</h2><p>Manage team accounts, roles, zones, passwords, and access status.</p></div>
        <button type="button" class="primary-button" id="add-staff-button">+ Add Staff Member</button>
      </div>
      <div class="permissions-grid" aria-label="Role permissions">
        <article class="permission-card"><h3>Super Admin</h3><p>Full workspace access, staff management, pricing and settings, payment review, assignment, and record deletion.</p></article>
        <article class="permission-card"><h3>Sales &amp; Billing</h3><p>Inquiries, orders, payment verification, triage, technician assignment, and field updates. No staff, pricing, settings, or delete access.</p></article>
        <article class="permission-card"><h3>Technician</h3><p>Assigned or zone-matched field jobs and job notes only. No payment details, revenue summaries, staff, or catalog/settings access.</p></article>
      </div>
      <p class="notice" id="staff-error" role="alert" hidden></p>
      <section class="section-card staff-table-wrap" aria-label="Staff accounts">
        <table class="staff-table">
          <thead><tr><th>Name</th><th>Contact</th><th>Role</th><th>Assigned Zone</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
          <tbody id="staff-records"><tr><td colspan="7" class="empty">Loading staff accounts…</td></tr></tbody>
        </table>
      </section>
      <div class="staff-modal" id="staff-modal" role="dialog" aria-modal="true" aria-labelledby="staff-modal-title" hidden>
        <div class="staff-dialog">
          <div class="staff-dialog-head">
            <div><h2 id="staff-modal-title">Add Staff Member</h2><p id="staff-modal-description">Create a sign-in account and assign its workspace role.</p></div>
            <button type="button" class="secondary-button" id="close-staff-modal" aria-label="Close dialog">Close</button>
          </div>
          <form id="staff-form" class="staff-form">
            <p id="staff-account-name" class="staff-account-name" hidden></p>
            <div id="staff-profile-fields" class="staff-profile-fields">
              <label>Full Name<input name="full_name" maxlength="100" autocomplete="name" required></label>
              <label>Email<input name="email" type="email" maxlength="150" autocomplete="email" required></label>
              <label>Phone (optional)<input name="phone" type="tel" maxlength="30" autocomplete="tel"></label>
              <label>Role<select name="role" required>
                <option value="super_admin">Super Admin</option>
                <option value="sales_billing">Sales &amp; Billing</option>
                <option value="technician">Technician</option>
              </select></label>
              <label>Assigned Zone<select name="assigned_zone" required>
                <option>All</option><option>Ongata Rongai</option><option>Wangige</option><option>Bungoma</option>
              </select></label>
            </div>
            <label id="staff-password-label" class="full-width"><span>Password</span><input name="password" type="password" minlength="8" maxlength="255" autocomplete="new-password"></label>
            <label id="staff-password-confirm-label" class="full-width"><span>Confirm Password</span><input name="password_confirmation" type="password" minlength="8" maxlength="255" autocomplete="new-password"></label>
            <div class="staff-form-footer">
              <button type="button" class="secondary-button" id="cancel-staff-form">Cancel</button>
              <button type="submit" class="primary-button" id="save-staff-button">Create Account</button>
            </div>
          </form>
        </div>
      </div>
    </section>
    <?php endif; ?>
  </main>

  <script>
    (function () {
      "use strict";
      const state = { csrfToken: <?= json_encode(auth_csrf_token(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, technicians: [], staff: [], staffMode: "create", selectedStaff: null };
      const currentRole = <?= json_encode($adminUser['role'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
      const currentUserId = <?= (int) $adminUser['id'] ?>;
      const isSuperAdmin = <?= $isSuperAdmin ? 'true' : 'false' ?>;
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

      function showStaffError(message) {
        const notice = document.getElementById("staff-error");
        if (!notice) return;
        notice.textContent = message;
        notice.hidden = false;
      }

      function clearStaffError() {
        const notice = document.getElementById("staff-error");
        if (notice) notice.hidden = true;
      }

      function renderStaff(users) {
        const records = document.getElementById("staff-records");
        if (!records) return;
        state.staff = users;
        if (!users.length) {
          records.innerHTML = '<tr><td colspan="7" class="empty">No staff accounts found.</td></tr>';
          return;
        }
        const roleLabels = {
          super_admin: "Super Admin",
          sales_billing: "Sales & Billing",
          technician: "Technician"
        };
        records.innerHTML = users.map(function (user) {
          const phone = user.phone ? String(user.phone) : "";
          const phoneDigits = phone.replace(/\D/g, "");
          const contact = phone
            ? '<a href="tel:' + escapeHtml(phone) + '">' + escapeHtml(phone) + '</a>' +
              (phoneDigits ? '<small><a href="https://wa.me/' + escapeHtml(phoneDigits) + '" target="_blank" rel="noopener">WhatsApp</a></small>' : "")
            : "—";
          const isActive = Number(user.is_active) === 1;
          const isCurrentUser = Number(user.id) === currentUserId;
          const toggleButton = isCurrentUser
            ? '<button type="button" disabled title="Your account cannot be deactivated">Your account</button>'
            : '<button type="button" data-staff-toggle data-id="' + escapeHtml(user.id) + '" data-active="' + (isActive ? "0" : "1") + '">' +
              (isActive ? "Deactivate" : "Activate") + "</button>";
          return '<tr><td><strong>' + escapeHtml(user.full_name) + '</strong><small>' + escapeHtml(user.email) + "</small></td>" +
            '<td>' + contact + '</td><td><span class="staff-role ' + escapeHtml(user.role) + '">' +
            escapeHtml(roleLabels[user.role] || user.role) + '</span></td><td>' + escapeHtml(user.assigned_zone || "—") + '</td>' +
            '<td><span class="staff-state ' + (isActive ? "active" : "inactive") + '">' + (isActive ? "Active" : "Inactive") + '</span></td>' +
            '<td>' + escapeHtml(user.last_login_at ? dateLabel(user.last_login_at) : "Never") + '</td>' +
            '<td><div class="staff-actions"><button type="button" data-staff-edit data-id="' + escapeHtml(user.id) + '">Edit</button>' +
            '<button type="button" data-staff-reset data-id="' + escapeHtml(user.id) + '">Reset Password</button>' +
            toggleButton + '</div></td></tr>';
        }).join("");
      }

      async function loadStaff() {
        if (!isSuperAdmin) return;
        clearStaffError();
        try {
          const result = await apiRequest({
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ action: "list_users", csrf_token: state.csrfToken })
          });
          renderStaff(result.users || []);
        } catch (error) {
          showStaffError(error.message);
          const records = document.getElementById("staff-records");
          if (records) records.innerHTML = '<tr><td colspan="7" class="empty">Staff accounts could not be loaded.</td></tr>';
        }
      }

      function closeStaffDialog() {
        const modal = document.getElementById("staff-modal");
        if (!modal) return;
        modal.hidden = true;
        document.getElementById("add-staff-button").focus();
      }

      function openStaffDialog(mode, user) {
        const modal = document.getElementById("staff-modal");
        const form = document.getElementById("staff-form");
        if (!modal || !form) return;
        const profileFields = document.getElementById("staff-profile-fields");
        const accountName = document.getElementById("staff-account-name");
        const password = form.elements.namedItem("password");
        const passwordConfirmation = form.elements.namedItem("password_confirmation");
        state.staffMode = mode;
        state.selectedStaff = user || null;
        form.reset();
        profileFields.hidden = mode === "reset";
        profileFields.querySelectorAll("input, select").forEach(function (field) {
          field.disabled = mode === "reset";
        });
        accountName.hidden = mode !== "reset";
        accountName.textContent = mode === "reset" && user ? "Reset password for " + user.full_name : "";
        document.getElementById("staff-modal-title").textContent =
          mode === "create" ? "Add Staff Member" : mode === "reset" ? "Reset Password" : "Edit Staff Profile";
        document.getElementById("staff-modal-description").textContent =
          mode === "create" ? "Create a sign-in account and assign its workspace role."
            : mode === "reset" ? "Choose a new password for this staff account."
              : "Update this account's name, contact, role, zone, or password.";
        document.getElementById("save-staff-button").textContent =
          mode === "create" ? "Create Account" : mode === "reset" ? "Save Password" : "Save Changes";
        document.getElementById("staff-password-label").querySelector("span").textContent =
          mode === "reset" ? "New Password" : mode === "edit" ? "New Password (optional)" : "Password";
        password.required = mode !== "edit";
        password.value = "";
        passwordConfirmation.required = mode !== "edit";
        passwordConfirmation.value = "";
        if (user) {
          form.elements.namedItem("full_name").value = user.full_name || "";
          form.elements.namedItem("email").value = user.email || "";
          form.elements.namedItem("phone").value = user.phone || "";
          form.elements.namedItem("role").value = user.role;
          form.elements.namedItem("assigned_zone").value = user.assigned_zone || "All";
          form.elements.namedItem("role").disabled = mode === "reset" || Number(user.id) === currentUserId;
        } else {
          form.elements.namedItem("role").value = "technician";
          form.elements.namedItem("assigned_zone").value = "All";
          form.elements.namedItem("role").disabled = false;
        }
        clearStaffError();
        modal.hidden = false;
        password.focus();
        if (mode !== "reset") form.elements.namedItem("full_name").focus();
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
        const tab = event.target.closest("[data-workspace-tab]");
        if (tab && isSuperAdmin) {
          const showStaff = tab.dataset.workspaceTab === "staff";
          document.getElementById("workspace-panel").hidden = showStaff;
          document.getElementById("staff-panel").hidden = !showStaff;
          document.querySelectorAll("[data-workspace-tab]").forEach(function (item) {
            item.setAttribute("aria-current", item === tab ? "page" : "false");
          });
          if (showStaff) await loadStaff();
          return;
        }

        if (event.target.closest("#add-staff-button")) {
          openStaffDialog("create", null);
          return;
        }
        if (event.target.closest("#close-staff-modal, #cancel-staff-form")) {
          closeStaffDialog();
          return;
        }
        if (event.target.id === "staff-modal") {
          closeStaffDialog();
          return;
        }

        const editButton = event.target.closest("[data-staff-edit], [data-staff-reset]");
        if (editButton && isSuperAdmin) {
          const user = state.staff.find(function (item) { return Number(item.id) === Number(editButton.dataset.id); });
          if (user) openStaffDialog(editButton.hasAttribute("data-staff-reset") ? "reset" : "edit", user);
          return;
        }

        const toggleButton = event.target.closest("[data-staff-toggle]");
        if (toggleButton && isSuperAdmin) {
          const user = state.staff.find(function (item) { return Number(item.id) === Number(toggleButton.dataset.id); });
          const isActive = Number(toggleButton.dataset.active);
          if (!user || !window.confirm((isActive ? "Activate " : "Deactivate ") + user.full_name + "?")) return;
          toggleButton.disabled = true;
          try {
            await apiRequest({
              method: "POST",
              headers: { "Content-Type": "application/json", "Accept": "application/json" },
              body: JSON.stringify({
                action: "toggle_user_status",
                id: user.id,
                is_active: isActive,
                csrf_token: state.csrfToken
              })
            });
            await loadStaff();
          } catch (error) {
            showStaffError(error.message);
            toggleButton.disabled = false;
          }
        }
      });

      document.addEventListener("keydown", function (event) {
        const modal = document.getElementById("staff-modal");
        if (event.key === "Escape" && modal && !modal.hidden) closeStaffDialog();
      });

      const staffForm = document.getElementById("staff-form");
      if (staffForm) {
        staffForm.addEventListener("submit", async function (event) {
          event.preventDefault();
          const password = staffForm.elements.namedItem("password").value;
          const passwordConfirmation = staffForm.elements.namedItem("password_confirmation").value;
          if (password !== passwordConfirmation) {
            showStaffError("The password and confirmation do not match.");
            return;
          }
          const selected = state.selectedStaff;
          const isReset = state.staffMode === "reset";
          const body = {
            action: state.staffMode === "create" ? "create_user" : "update_user",
            csrf_token: state.csrfToken,
            full_name: isReset ? selected.full_name : staffForm.elements.namedItem("full_name").value,
            email: isReset ? selected.email : staffForm.elements.namedItem("email").value,
            phone: isReset ? selected.phone : staffForm.elements.namedItem("phone").value,
            role: isReset ? selected.role : staffForm.elements.namedItem("role").value,
            assigned_zone: isReset ? selected.assigned_zone : staffForm.elements.namedItem("assigned_zone").value
          };
          if (state.staffMode !== "create") body.id = selected.id;
          if (password !== "") body.password = password;
          if (state.staffMode === "create" && password === "") {
            showStaffError("Enter a password for the new account.");
            return;
          }

          const saveButton = document.getElementById("save-staff-button");
          saveButton.disabled = true;
          clearStaffError();
          try {
            await apiRequest({
              method: "POST",
              headers: { "Content-Type": "application/json", "Accept": "application/json" },
              body: JSON.stringify(body)
            });
            document.getElementById("staff-modal").hidden = true;
            await loadStaff();
          } catch (error) {
            showStaffError(error.message);
          } finally {
            saveButton.disabled = false;
          }
        });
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
