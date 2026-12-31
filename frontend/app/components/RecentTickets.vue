<template>
  <section class="card border-0 shadow-sm p-4 mt-4">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h5 class="fw-bold mb-1">Recent Tickets</h5>
        <p class="text-secondary small mb-0">
          Latest support requests
        </p>
      </div>

      <NuxtLink
        to="/tickets"
        class="btn btn-outline-primary btn-sm"
      >
        View all
      </NuxtLink>
    </div>

    <!-- Tabla -->
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr class="text-secondary small">
            <th>Ticket</th>
            <th>Requester</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td>
              <strong>#TK-001</strong>
              <div class="text-secondary small">
                Login access issue
              </div>
            </td>
            <td>John Smith</td>
            <td>
              <span class="badge bg-danger-subtle text-danger">
                High
              </span>
            </td>
            <td>
              <span class="badge bg-primary-subtle text-primary">
                Open
              </span>
            </td>
            <td class="text-secondary small">Dec 30, 2026</td>
          </tr>

          <tr>
            <td>
              <strong>#TK-002</strong>
              <div class="text-secondary small">
                Email configuration
              </div>
            </td>
            <td>Emma Wilson</td>
            <td>
              <span class="badge bg-warning-subtle text-warning">
                Medium
              </span>
            </td>
            <td>
              <span class="badge bg-warning-subtle text-warning">
                In Progress
              </span>
            </td>
            <td class="text-secondary small">Dec 29, 2026</td>
          </tr>

          <tr>
            <td>
              <strong>#TK-003</strong>
              <div class="text-secondary small">
                Printer not working
              </div>
            </td>
            <td>Michael Brown</td>
            <td>
              <span class="badge bg-success-subtle text-success">
                Low
              </span>
            </td>
            <td>
              <span class="badge bg-success-subtle text-success">
                Resolved
              </span>
            </td>
            <td class="text-secondary small">Dec 28, 2026</td>
          </tr>
        </tbody>
      </table>
    </div>

  </section>
</template>

