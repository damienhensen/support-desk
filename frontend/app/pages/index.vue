<template>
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
    <div class="flex flex-1 flex-col items-center justify-center gap-5 p-4">
      <NuxtImg src="/logo.svg" class="mx-auto w-full max-w-80 lg:hidden" />
      <div
        class="bg-card-bg border-border-muted flex w-full max-w-lg flex-col gap-10 rounded-xl border p-8"
      >
        <div class="flex flex-col items-center gap-2">
          <h1 class="text-2xl font-bold">Welcome back</h1>
          <p class="text-text-muted">Sign in to your account</p>
        </div>

        <div
          v-if="generalError.length"
          class="border-error-border bg-error-bg flex gap-2 rounded-lg border p-4"
        >
          <Icon
            name="heroicons:exclamation-circle"
            class="text-error cursor-pointer text-2xl"
          />
          <p class="text-red-300">
            {{ generalError }}
          </p>
        </div>

        <form @submit.prevent="loginUser" class="flex flex-col gap-6">
          <div class="flex flex-col gap-2">
            <label for="email">E-mail address</label>

            <div class="relative w-full">
              <Icon
                name="heroicons:envelope"
                class="text-text-muted absolute top-1/2 left-4 -translate-y-1/2 text-2xl"
              />

              <Icon
                v-if="emailError.length"
                name="heroicons:exclamation-circle"
                class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
              />

              <input
                v-model="email"
                :class="[
                  {
                    'border-border-muted pr-4': !emailError.length,
                    'border-error-border pr-12': emailError.length,
                  },
                  'w-full rounded-lg border py-2 pl-12 outline-none',
                ]"
                type="email"
                id="email"
                placeholder="Enter your e-mail"
              />
            </div>
            <span class="text-error" v-if="emailError.length">
              {{ emailError }}
            </span>
          </div>

          <div class="flex flex-col gap-2">
            <label for="password">Password</label>

            <div class="relative w-full">
              <Icon
                name="heroicons:lock-closed"
                class="text-text-muted absolute top-1/2 left-4 -translate-y-1/2 text-2xl"
              />

              <Icon
                v-if="passwordHidden"
                @click="passwordHidden = !passwordHidden"
                name="heroicons:eye"
                class="text-text-muted absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
              />

              <Icon
                v-else
                @click="passwordHidden = !passwordHidden"
                name="heroicons:eye-slash"
                class="text-text-muted absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
              />

              <Icon
                v-if="passwordError.length"
                name="heroicons:exclamation-circle"
                class="text-error absolute top-1/2 right-12 -translate-y-1/2 cursor-pointer text-2xl"
              />

              <input
                v-model="password"
                :class="[
                  {
                    'border-border-muted px-12': !passwordError.length,
                    'border-error-border pr-20 pl-12': passwordError.length,
                  },
                  'w-full rounded-lg border py-2 outline-none',
                ]"
                :type="passwordHidden ? 'password' : 'text'"
                id="password"
                placeholder="Enter your password"
              />
            </div>

            <span class="text-error" v-if="passwordError.length">
              {{ passwordError }}
            </span>
          </div>

          <div class="flex flex-wrap justify-between gap-4">
            <label class="relative flex cursor-pointer items-center gap-2">
              <input
                v-model="rememberChecked"
                type="checkbox"
                id="remember"
                class="absolute appearance-none"
              />
              <span
                :class="[
                  { 'bg-primary': rememberChecked },
                  'border-primary flex h-6 w-6 items-center justify-center rounded-md border',
                ]"
              >
                <Icon
                  v-if="rememberChecked"
                  name="heroicons:check"
                  class="text-2xl"
                />
              </span>
              <span>Remember me</span>
            </label>

            <nuxt-link
              to="/forgot-password"
              class="text-primary hover:text-primary-hover"
              >Forgot password?</nuxt-link
            >
          </div>
          <button
            class="bg-primary hover:bg-primary-hover cursor-pointer rounded-md py-3 font-medium"
          >
            <span v-if="loading" class="flex items-center justify-center gap-2">
              <Icon name="tabler:loader" class="animate-spin text-lg" />
              <span>Signing in...</span>
            </span>
            <span v-else>Sign in</span>
          </button>
        </form>

        <p class="text-text-muted flex flex-wrap justify-center gap-1">
          <span>Don't have an account?</span>
          <nuxt-link to="/contact" class="text-primary hover:text-primary-hover"
            >Contact your administrator.</nuxt-link
          >
        </p>
      </div>
      <p class="text-text-muted text-center">
        &copy; {{ new Date().getFullYear() }} - Hensen
      </p>
    </div>

    <NuxtImg
      src="/assets/wave.png"
      class="-z-1 -mt-18 block w-full lg:hidden"
    />
  </div>
</template>

<script setup>
definePageMeta({
  layout: "guest",
});

const loading = ref(false);

const email = ref("");
const password = ref("");
const rememberChecked = ref(false);

const passwordHidden = ref(true);

const emailError = ref("");
const passwordError = ref("");
const generalError = ref("");

const loginUser = async () => {
  loading.value = true;

  const config = useRuntimeConfig().public;

  // Login
  const response = await useApi(config.apiBase + "/login", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },

    credentials: "include",

    body: JSON.stringify({
      email: email.value,
      password: password.value,
      remember: rememberChecked.value,
    }),
  });

  if (!response.ok) {
    if (response.status == 500) {
      emailError.value = "";
      passwordError.value = "";
      generalError.value = "Something went wrong. Please try again later.";
    }

    if (response.status == 422) {
      generalError.value = "Your credentials were invalid. Please try again.";

      const data = await response.json();
      const errors = data.errors;

      if (Object.keys(errors).length) {
        if (errors["email"]) {
          emailError.value = errors["email"][0];
        } else {
          emailError.value = "";
        }

        if (errors["password"]) {
          passwordError.value = errors["password"][0];
        } else {
          passwordError.value = "";
        }
      }
    }

    if (response.status == 401) {
      generalError.value = "Your credentials were invalid. Please try again.";

      const data = await response.json();
      const errors = data.errors;

      if (Object.keys(errors).length) {
        if (errors["email"]) {
          emailError.value = errors["email"][0];
          passwordError.value = errors["email"][0];
        } else {
          emailError.value = "Your e-mail or password was incorrect.";
          passwordError.value = "Your e-mail or password was incorrect.";
        }
      }
    }

    loading.value = false;

    return;
  }

  generalError.value = "";
  emailError.value = "";
  passwordError.value = "";

  loading.value = false;

  // TODO: Could be logged out due to failing refresh, redirect to intended page.
  navigateTo("/team/invite");
};
</script>
