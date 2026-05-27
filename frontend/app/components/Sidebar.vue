<template>
  <aside
    class="border-border-divider gradient relative hidden w-80 flex-col gap-8 border-r p-8 lg:flex"
  >
    <NuxtImg src="/logo.svg" class="w-full max-w-52" />

    <div class="flex flex-col gap-4">
      <div class="flex flex-col gap-2">
        <h2 class="text-text-muted text-sm font-semibold uppercase">Main</h2>

        <nav class="flex flex-col gap-1">
          <NavLink link="/dashboard" icon="heroicons:home" text="Dashboard" />
          <NavLink link="/tickets" icon="heroicons:ticket" text="Tickets" />
          <NavLink
            link="/organizations/create"
            icon="heroicons:building-office-2"
            text="Organizations"
          />
          <NavLink link="/customers" icon="heroicons:user" text="Customers" />
          <NavLink link="/reports" icon="heroicons:chart-bar" text="Reports" />
          <NavLink
            link="/team/invite"
            icon="heroicons:user-group"
            text="Team"
          />
        </nav>
      </div>

      <div class="flex flex-col gap-2">
        <h2 class="text-text-muted text-sm font-semibold uppercase">
          Settings
        </h2>

        <nav class="flex flex-col gap-1">
          <NavLink
            link="/settings"
            icon="heroicons:cog-6-tooth"
            text="Settings"
          />
          <NavLink
            link="/logs"
            icon="heroicons:document-text"
            text="Audit Logs"
          />
        </nav>
      </div>
    </div>
  </aside>
</template>
