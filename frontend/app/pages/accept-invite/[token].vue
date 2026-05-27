<template>
  <AcceptInviteSkeleton v-if="loadingRender" />
  <div v-else class="flex h-full flex-col lg:flex-row">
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
              <p class="text-text-muted">
                {{ roleDescription[role] }}
              </p>
            </div>
          </div>

          <div class="flex flex-col">
            <div
              class="border-border-muted flex items-center justify-between border-b pb-2"
            >
              <p class="text-text-muted">Invited as</p>
              <p
                class="bg-primary/25 text-primary rounded-full px-3 py-1 text-sm font-medium"
              >
                {{ role }}
              </p>
            </div>
            <div class="border-border-muted flex justify-between border-b py-2">
              <p class="text-text-muted">Organization</p>
              <p>{{ organization }}</p>
            </div>
            <div class="border-border-muted flex justify-between border-b py-2">
              <p class="text-text-muted">Invited by</p>
              <p>{{ invitedBy }}</p>
            </div>
            <div class="border-border-muted flex justify-between border-b py-2">
              <p class="text-text-muted">E-mail</p>
              <p>{{ email }}</p>
            </div>
            <div class="flex justify-between pt-2">
              <p class="text-text-muted">Invitation sent</p>
              <p>{{ invitedAtString }}</p>
            </div>
          </div>

          <InfoCard
            title="Your information is secure"
            description="Your personal data  is encrypted and safe with Support Desk."
          />
        </div>
        <div class="flex flex-1 flex-col p-6">
          <div class="mb-4 flex flex-col gap-2">
            <h1 class="text-2xl font-bold">Create your account</h1>
            <p class="text-text-muted">Set a secure password to get started.</p>
          </div>

          <div
            v-if="generalError.length"
            class="border-error-border bg-error-bg mb-4 flex gap-2 rounded-lg border p-4"
          >
            <Icon
              name="heroicons:exclamation-circle"
              class="text-error cursor-pointer text-2xl"
            />
            <p class="text-red-300">
              {{ generalError }}
            </p>
          </div>

          <form @submit.prevent="acceptInvite" class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
              <label for="name">Full Name</label>

              <div class="relative w-full">
                <input
                  v-model="name"
                  class="border-border-muted w-full rounded-lg border py-2 pr-4 pl-4 outline-none"
                  type="text"
                  id="name"
                  placeholder="Enter your full name"
                  disabled
                />
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <label for="email">E-mail Address</label>

              <div class="relative w-full">
                <input
                  v-model="email"
                  class="border-border-muted w-full rounded-lg border py-2 pr-4 pl-4 outline-none"
                  type="email"
                  id="email"
                  placeholder="Enter your e-mail"
                  disabled
                />
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <label for="password">Password</label>

              <div class="relative w-full">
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
                      'border-border-muted pr-12 pl-4': !passwordError.length,
                      'border-error-border pr-20 pl-4': passwordError.length,
                    },
                    'w-full rounded-lg border py-2 outline-none',
                  ]"
                  :type="passwordHidden ? 'password' : 'text'"
                  id="password"
                  placeholder="Enter your password"
                />
              </div>

              <div class="mt-1 flex gap-2">
                <div
                  :class="[
                    { 'bg-primary': strength >= s },
                    'border-primary flex-1 rounded-lg border py-1',
                  ]"
                  v-for="s in 4"
                ></div>
              </div>
              <p class="text-text-muted text-right text-sm">
                {{ strengthText[strength] }}
              </p>

              <span class="text-error mt-1" v-if="passwordError.length">
                {{ passwordError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="confirmPassword">Confirm Password</label>

              <div class="relative w-full">
                <Icon
                  v-if="confirmPasswordHidden"
                  @click="confirmPasswordHidden = !confirmPasswordHidden"
                  name="heroicons:eye"
                  class="text-text-muted absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <Icon
                  v-else
                  @click="confirmPasswordHidden = !confirmPasswordHidden"
                  name="heroicons:eye-slash"
                  class="text-text-muted absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <Icon
                  v-if="confirmPasswordError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-12 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="confirmPassword"
                  :class="[
                    {
                      'border-border-muted pr-12 pl-4':
                        !confirmPasswordError.length,
                      'border-error-border pr-20 pl-4':
                        confirmPasswordError.length,
                    },
                    'w-full rounded-lg border py-2 outline-none',
                  ]"
                  :type="confirmPasswordHidden ? 'password' : 'text'"
                  id="confirmPassword"
                  placeholder="Enter your password"
                />
              </div>

              <div v-if="passwordsMatch != null">
                <div
                  class="flex items-center gap-2 text-green-400"
                  v-if="passwordsMatch"
                >
                  <Icon name="heroicons:check" class="text-lg" />
                  <span>Passwords match</span>
                </div>
                <div class="text-error flex items-center gap-2" v-else>
                  <Icon name="heroicons:x-mark" class="text-lg" />
                  <span>Passwords don't match</span>
                </div>
              </div>

              <span class="text-error" v-if="confirmPasswordError.length">
                {{ confirmPasswordError }}
              </span>
            </div>

            <button
              @click="registerUser"
              :disabled="loading"
              class="bg-primary hover:bg-primary-hover cursor-pointer rounded-md py-3 font-medium"
            >
              <span
                v-if="loading"
                class="flex items-center justify-center gap-2"
              >
                <Icon name="tabler:loader" class="animate-spin text-lg" />
                <span>Setting up account...</span>
              </span>
              <span v-else>Accept Invitation & Continue</span>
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

<script setup>
import { zxcvbnOptions, zxcvbn } from "@zxcvbn-ts/core";
import * as zxcvbnEnPackage from "@zxcvbn-ts/language-en";

zxcvbnOptions.setOptions({
  translations: {
    ...zxcvbnEnPackage.translations,
  },
  dictionary: {
    ...zxcvbnEnPackage.dictionary,
  },
});

const roleDescription = {
  Client:
    "You've been invited to create and track support requests for your organization.",
  "Support Agent":
    "You've been invited to join the team and start managing support requests efficiently.",
  Admin:
    "You've been invited to help manage the platform, users, organizations, and support operations.",
};

definePageMeta({
  layout: "guest",
});

onMounted(async () => {
  await getInviteData();
});

const getInviteData = async () => {
  const route = useRoute();
  const response = await useApi(`/invites/${route.params.token}`);

  if (!response || !response.ok) {
    return;
  }

  const json = await response.json();

  name.value = json.data.name;
  email.value = json.data.email;
  role.value = json.data.role;
  organization.value = json.data.organization;
  invitedBy.value = json.data.invited_by;
  invitedAt.value = json.data.invited_at;

  loadingRender.value = false;
};

const loadingRender = ref(true);
const loading = ref(false);

const name = ref("");
const email = ref("");
const role = ref("");
const organization = ref(null);
const invitedBy = ref("");
const invitedAt = ref("");
const invitedAtString = computed(() =>
  new Intl.DateTimeFormat("en-US", {
    day: "2-digit",
    month: "short",
    year: "numeric",
    hour: "numeric",
    minute: "2-digit",
    hour12: true,
  })
    .format(new Date(invitedAt.value))
    .replace(/,([^,]*)$/, " •$1"),
);

const password = ref("");
const confirmPassword = ref("");

const passwordHidden = ref(true);
const confirmPasswordHidden = ref(true);

const passwordError = ref("");
const confirmPasswordError = ref("");
const generalError = ref("");

const strength = computed(
  () =>
    zxcvbn(password.value, [
      organization.value,
      invitedBy.value,
      name.value,
      email.value,
    ]).score,
);

const passwordsMatch = computed(() => {
  return confirmPassword.value.length
    ? password.value == confirmPassword.value
    : null;
});

const strengthText = ["Very weak", "Weak", "Okay", "Good", "Strong"];

const registerUser = async () => {
  loading.value = true;

  // Register
  const route = useRoute();
  const response = await useApi(`/invites/${route.params.token}`, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },

    credentials: "include",

    body: JSON.stringify({
      password: password.value,
      confirm_password: confirmPassword.value,
    }),
  });

  if (!response.ok) {
    if (response.status == 500) {
      passwordError.value = "";
      confirmPasswordError.value = "";
      generalError.value = "Something went wrong. Please try again later.";
    }

    if (response.status == 422) {
      generalError.value = "Your credentials were invalid. Please try again.";

      const data = await response.json();
      const errors = data.errors;

      if (Object.keys(errors).length) {
        if (errors["password"]) {
          passwordError.value = errors["password"][0];
        } else {
          passwordError.value = "";
        }

        if (errors["confirm_password"]) {
          confirmPasswordError.value = errors["confirm_password"][0];
        } else {
          confirmPasswordError.value = "";
        }
      }
    }

    loading.value = false;

    return;
  }

  generalError.value = "";
  passwordError.value = "";
  confirmPasswordError.value = "";

  loading.value = false;

  // TODO: Could be logged out due to failing refresh, redirect to intended page.
  navigateTo("/team/invite");
};
</script>
