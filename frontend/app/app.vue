<template>
  <div>
    <AppHeader />

    <div class="d-flex">

      <AppSidebar />

      <main class="flex-grow-1 p-4 bg-light">
        <h1 class="fw-bold">Welcome to DevFlow</h1>

        <p class="text-secondary">
          Helpdesk Management Platform
        </p>
        <DashboardStats />

        <div class="card border-0 shadow-sm p-4 mt-4">
          <h5>Dashboard</h5>
          <p class="text-secondary mb-0">
            Your support workspace is ready.
          </p>
        </div>
      </main>

    </div>
  </div>
</template>

