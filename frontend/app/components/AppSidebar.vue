
<template>
  <aside class="sidebar bg-white border-end p-3">

    <p class="text-uppercase text-secondary small fw-bold mb-3">
      Workspace
    </p>

    <nav class="nav flex-column gap-2">

      <NuxtLink to="/" class="nav-link active">
        <span class="me-2">📊</span>
        Dashboard
      </NuxtLink>

      <NuxtLink to="/tickets" class="nav-link text-dark">
        <span class="me-2">🎫</span>
        Tickets
      </NuxtLink>

      <NuxtLink to="/users" class="nav-link text-dark">
        <span class="me-2">👥</span>
        Users
      </NuxtLink>

      <NuxtLink to="/settings" class="nav-link text-dark">
        <span class="me-2">⚙️</span>
        Settings
      </NuxtLink>

    </nav>

  </aside>
</template>

<style scoped>
.sidebar {
  width: 240px;
  min-height: calc(100vh - 70px);
}

.nav-link {
  border-radius: 8px;
  padding: 10px 12px;
}

.nav-link.active {
  background-color: #e8f0ff;
  color: #0d6efd;
  font-weight: 600;
}
</style>
