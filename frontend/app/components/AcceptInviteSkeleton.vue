<template>
  <div
    class="bg-app-bg/40 absolute top-0 right-0 bottom-0 left-0 z-1 flex items-center justify-center"
  >
    <Icon name="tabler:loader" class="animate-spin text-7xl" />
  </div>
  <div class="flex h-full flex-col lg:flex-row">
    <div
      class="border-border-divider gradient relative hidden w-115 flex-col gap-8 border-r p-14 pt-32 lg:flex"
    >
      <NuxtImg src="/logo.svg" class="mx-auto w-full max-w-80" />

      <div>
        <p class="text-4xl font-bold">Smarter support.</p>
        <p class="text-4xl font-bold">Better outcomes.</p>
      </div>
      <div>
        <p class="leading-7">
          SupportDesk helps your team manage tickets, collaborate efficiently,
          and keep your clients happy - every time.
        </p>
      </div>

      <div class="flex flex-col gap-8">
        <USP
          icon="heroicons:ticket"
          title="Organize requests"
          description="Track, prioritize, and resolve tickets in one place."
        />
        <USP
          icon="heroicons:user-group"
          title="Team collaboration"
          description="Assign tasks, share updates, and work together seamlessly."
        />
        <USP
          icon="heroicons:chart-bar"
          title="Data-driven insights"
          description="Measure performance and improve customer satisfaction."
        />
      </div>

      <NuxtImg
        src="/assets/wave.png"
        class="absolute right-0 bottom-20 left-0"
      />
    </div>
    <div class="flex flex-1 flex-col p-8">
      <h1 class="mb-2 text-4xl font-medium">Accept Invitation</h1>
      <p class="text-text-muted mb-8">
        You've been invited to join Support Desk
      </p>

      <div
        class="bg-card-bg border-border-muted flex flex-col rounded-md border xl:flex-row"
      >
        <div
          class="border-border-muted flex flex-col gap-8 border-b p-6 xl:w-100 xl:border-r xl:text-sm 2xl:w-120 2xl:text-base"
        >
          <div class="flex items-center gap-4">
            <div
              class="bg-primary flex h-14 w-14 items-center justify-center rounded-full text-lg font-semibold"
            >
              <Icon name="heroicons-solid:envelope" class="text-2xl" />
            </div>

            <div class="flex flex-1 flex-col gap-1">
              <h2 class="text-lg font-medium">You've been invited!</h2>
              <p
                class="text-text-muted bg-primary/25 h-10 w-full rounded-full"
              ></p>
            </div>
          </div>

          <div class="flex flex-col">
            <div
              class="border-border-muted flex items-center justify-between border-b pb-2"
            >
              <p class="text-text-muted">Invited as</p>
              <p
                class="bg-primary/25 text-primary h-5 w-12 rounded-full px-3 py-1 text-sm font-medium"
              ></p>
            </div>
            <div class="border-border-muted flex justify-between border-b py-2">
              <p class="text-text-muted">Organization</p>
              <p class="bg-primary/25 h-5 w-24 rounded-full"></p>
            </div>
            <div class="border-border-muted flex justify-between border-b py-2">
              <p class="text-text-muted">Invited by</p>
              <p class="bg-primary/25 h-5 w-18 rounded-full"></p>
            </div>
            <div class="border-border-muted flex justify-between border-b py-2">
              <p class="text-text-muted">E-mail</p>
              <p class="bg-primary/25 h-5 w-32 rounded-full"></p>
            </div>
            <div class="flex justify-between pt-2">
              <p class="text-text-muted">Invitation sent</p>
              <p class="bg-primary/25 h-5 w-48 rounded-full"></p>
            </div>
          </div>

          <InfoCard
            title="Your information is secure"
            description="Your personal data  is encrypted and safe with Support Desk."
          />
        </div>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex flex-col gap-2">
            <h1 class="text-2xl font-bold">Create your account</h1>
            <p class="text-text-muted">Set a secure password to get started.</p>
          </div>

          <form class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
              <label for="name">Full Name</label>

              <div class="relative w-full">
                <input
                  class="border-border-muted bg-primary/25 w-full rounded-lg border py-2 pr-4 pl-4 outline-none"
                  type="text"
                  id="name"
                  disabled
                />
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <label for="email">E-mail Address</label>

              <div class="relative w-full">
                <input
                  class="border-border-muted bg-primary/25 w-full rounded-lg border py-2 pr-4 pl-4 outline-none"
                  type="email"
                  id="email"
                  disabled
                />
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <label for="password">Password</label>

              <div class="relative w-full">
                <Icon
                  name="heroicons:eye"
                  class="text-text-muted absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  class="border-border-muted w-full rounded-lg border py-2 pr-12 pl-4 outline-none"
                  type="password"
                  id="password"
                  placeholder="Enter your password"
                  disabled
                />
              </div>

              <div class="mt-1 flex gap-2">
                <div
                  class="border-primary flex-1 rounded-lg border py-1"
                  v-for="s in 4"
                ></div>
              </div>
              <p class="text-right text-sm">Very weak</p>
            </div>

            <div class="flex flex-col gap-2">
              <label for="confirmPassword">Confirm Password</label>

              <div class="relative w-full">
                <Icon
                  name="heroicons:eye"
                  class="text-text-muted absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  class="border-border-muted w-full rounded-lg border py-2 pr-12 pl-4 outline-none"
                  type="password"
                  id="confirmPassword"
                  placeholder="Enter your password"
                  disabled
                />
              </div>
            </div>

            <button
              disabled
              class="bg-primary hover:bg-primary-hover cursor-pointer rounded-md py-3 font-medium"
            >
              <span>Accept Invitation & Continue</span>
            </button>
          </form>
        </div>
      </div>

      <p class="text-text-muted mt-8 flex flex-wrap justify-center gap-1">
        <span>Need help?</span>
        <nuxt-link to="/contact" class="text-primary hover:text-primary-hover"
          >Contact your administrator.</nuxt-link
        >
      </p>
    </div>

    <NuxtImg
      src="/assets/wave.png"
      class="-z-1 -mt-18 block w-full lg:hidden"
    />
  </div>
</template>
