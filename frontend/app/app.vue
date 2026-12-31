<template>
  <div>
    <!-- Barra superior -->
    <AppHeader />

    <div class="d-flex">
      <!-- Menu lateral -->
      <AppSidebar />

      <!-- Contenido principal -->
      <main class="flex-grow-1 p-4 bg-light">

        <h1 class="fw-bold">Welcome to DevFlow</h1>

        <p class="text-secondary">
          Helpdesk Management Platform
        </p>

        <!-- Estadisticas -->
        <DashboardStats />
        <!-- Graficos del Dashboard -->
         <DashboardCharts />
         <!-- Tickets recientes -->
          <RecentTickets />
          <!-- Actividad reciente -->
           <RecentActivity />

        <!-- Panel inferior -->
        <section class="card border-0 shadow-sm p-4 mt-4">
          <h5>Dashboard</h5>

          <p class="text-secondary mb-0">
            Your support workspace is ready.
          </p>
        </section>

      </main>
    </div>
  </div>
</template>
