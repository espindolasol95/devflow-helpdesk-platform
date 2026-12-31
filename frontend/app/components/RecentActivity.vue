<template>
  <section class="card border-0 shadow-sm p-4 mt-4">

    <!-- Encabezado -->
    <div class="mb-4">
      <h5 class="fw-bold mb-1">Recent Activity</h5>
      <p class="text-secondary small mb-0">
        Latest updates from your support team
      </p>
    </div>

    <!-- Lista de actividades -->
    <div class="activity-list">

      <div class="activity-item">
        <div class="activity-icon bg-primary-subtle text-primary">
          <span>+</span>
        </div>
        <div class="flex-grow-1">
          <p class="mb-1">
            <strong>John Smith</strong> created a new ticket
          </p>
          <p class="text-secondary small mb-0">
            Login access issue
          </p>
          <small class="text-secondary">10 minutes ago</small>
        </div>
      </div>

      <div class="activity-item">
        <div class="activity-icon bg-warning-subtle text-warning">
          <span>↻</span>
        </div>
        <div class="flex-grow-1">
          <p class="mb-1">
            <strong>Emma Wilson</strong> updated a ticket
          </p>
          <p class="text-secondary small mb-0">
            Email configuration
          </p>
          <small class="text-secondary">35 minutes ago</small>
        </div>
      </div>

      <div class="activity-item">
        <div class="activity-icon bg-success-subtle text-success">
          <span>✓</span>
        </div>
        <div class="flex-grow-1">
          <p class="mb-1">
            <strong>Michael Brown</strong> resolved a ticket
          </p>
          <p class="text-secondary small mb-0">
            Printer not working
          </p>
          <small class="text-secondary">1 hour ago</small>
        </div>
      </div>

    </div>

  </section>
</template>

<style scoped>
.activity-list {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.activity-item {
  display: flex;
  align-items: flex-start;
  gap: 15px;
}

.activity-icon {
  width: 36px;
  height: 36px;
  min-width: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  font-weight: bold;
  font-size: 18px;
}

.activity-item p {
  font-size: 14px;
}
</style>
