<template>
  <header class="navbar navbar-expand-lg bg-white border-bottom px-4 py-3">
    <div class="container-fluid">
      <!-- Logo y nombre de la plataforma -->
      <NuxtLink to="/" class="navbar-brand fw-bold fs-4">
        <span class="text-primary">Dev</span>Flow
      </NuxtLink>

      <!-- Buscador -->
      <div class="d-flex align-items-center ms-auto gap-3">
        <input
          type="search"
          class="form-control"
          placeholder="Search tickets..."
          aria-label="Search tickets"
        />

        <!-- Notificaciones -->
        <button
          class="btn btn-light position-relative"
          aria-label="Notifications"
        >
          <span>🔔</span>
        </button>

        <!-- Perfil -->
        <button class="btn btn-outline-secondary rounded-pill">Admin</button>
      </div>
    </div>
  </header>
</template>
