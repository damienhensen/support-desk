<template>
  <div class="flex h-full flex-col lg:flex-row">
    <Sidebar />

    <div class="flex flex-1 flex-col">
      <Header />
      <main class="flex flex-1 flex-col overflow-y-auto">
        <slot />
      </main>
    </div>
  </div>
</template>
