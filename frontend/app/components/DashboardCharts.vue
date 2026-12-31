<template>
  <section class="row g-4 mt-2">

    <!-- Gráfico de evolución de tickets -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm p-4 h-100">
        <h5 class="fw-bold mb-1">Ticket Overview</h5>
        <p class="text-secondary small">
          Monthly ticket activity
        </p>

        <div class="chart-placeholder">
          <div class="chart-bars">
            <div class="bar" style="height: 45%"></div>
            <div class="bar" style="height: 65%"></div>
            <div class="bar" style="height: 50%"></div>
            <div class="bar" style="height: 80%"></div>
            <div class="bar" style="height: 60%"></div>
            <div class="bar" style="height: 90%"></div>
            <div class="bar" style="height: 72%"></div>
          </div>
          <div class="chart-labels">
            <span>Mon</span>
            <span>Tue</span>
            <span>Wed</span>
            <span>Thu</span>
            <span>Fri</span>
            <span>Sat</span>
            <span>Sun</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Distribución de tickets -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm p-4 h-100">
        <h5 class="fw-bold mb-1">Ticket Status</h5>
        <p class="text-secondary small">
          Current distribution
        </p>

        <div class="status-list">
          <div class="status-item">
            <span class="status-dot bg-primary"></span>
            <span>Open</span>
            <strong>24</strong>
          </div>

          <div class="status-item">
            <span class="status-dot bg-warning"></span>
            <span>In Progress</span>
            <strong>36</strong>
          </div>

          <div class="status-item">
            <span class="status-dot bg-success"></span>
            <span>Resolved</span>
            <strong>68</strong>
          </div>
        </div>
      </div>
    </div>

  </section>
</template>

<style scoped>
.chart-placeholder {
  height: 220px;
  padding-top: 20px;
}

.chart-bars {
  height: 170px;
  display: flex;
  align-items: end;
  justify-content: space-around;
  gap: 12px;
  border-bottom: 1px solid #dee2e6;
}

.bar {
  width: 35px;
  background: #0d6efd;
  border-radius: 6px 6px 0 0;
}

.chart-labels {
  display: flex;
  justify-content: space-around;
  margin-top: 10px;
  font-size: 12px;
  color: #6c757d;
}

.status-list {
  display: flex;
  flex-direction: column;
  gap: 22px;
  margin-top: 30px;
}

.status-item {
  display: flex;
  align-items: center;
  gap: 10px;
}

.status-item strong {
  margin-left: auto;
}

.status-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}
</style>
