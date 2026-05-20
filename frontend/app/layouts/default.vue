<template>
  <div class="flex h-full flex-col lg:flex-row">
    <Sidebar />

    <div class="flex flex-1 flex-col">
      <Header />
      <main class="flex-1 overflow-y-auto p-8">
        <slot />
      </main>
    </div>
  </div>
</template>
