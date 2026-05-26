<template>
  <div class="p-8">
    <h1 class="mb-2 text-4xl font-medium">Invite User</h1>
    <p class="text-text-muted mb-4">
      Send an invitation to join your team. They'll receive an e-mail with
      instructions to get started.
    </p>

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

    <div class="flex gap-4">
      <div class="flex-1">
        <div class="bg-card-bg border-border-muted rounded-md border p-6">
          <h2 class="mb-4 text-lg font-medium">Invitation Details</h2>

          <form class="flex flex-col gap-4">
            <div class="flex flex-col gap-2">
              <label for="name">Full Name</label>

              <div class="relative w-full">
                <Icon
                  v-if="nameError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="name"
                  :class="[
                    {
                      'border-border-muted pr-4': !nameError.length,
                      'border-error-border pr-12': nameError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="text"
                  id="name"
                  placeholder="e.g. Jane Smith"
                />
              </div>
              <span class="text-error" v-if="nameError.length">
                {{ nameError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="email">E-mail Address</label>

              <div class="relative w-full">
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
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="email"
                  id="email"
                  placeholder="e.g. jane.smith@example.com"
                />
              </div>
              <span class="text-error" v-if="emailError.length">
                {{ emailError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="name">Role</label>

              <div
                :class="[
                  {
                    'border-border-muted pr-4': !roleError.length,
                    'border-error-border pr-12': roleError.length,
                  },
                  'relative w-full rounded-lg border py-2 pl-12 outline-none',
                ]"
              >
                <Icon
                  name="heroicons:user"
                  class="absolute top-1/2 left-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <Icon
                  v-if="roleError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <select name="" id="" class="w-full" v-model="role">
                  <option v-for="option in roleOptions" :value="option.value">
                    {{ option.key }}
                  </option>
                </select>
              </div>
              <span class="text-text-muted text-sm">{{ roleMessage }}</span>
              <span class="text-error" v-if="roleError.length">
                {{ roleError }}
              </span>
            </div>

            <div class="flex flex-col gap-2" v-if="role == 'Client'">
              <label for="organization"
                >Organization
                <span class="text-text-muted">(optional)</span></label
              >

              <div
                :class="[
                  {
                    'border-border-muted pr-4': !organizationError.length,
                    'border-error-border pr-12': organizationError.length,
                  },
                  'relative w-full rounded-lg border py-2 pl-12 outline-none',
                ]"
              >
                <Icon
                  name="heroicons:building-office"
                  class="absolute top-1/2 left-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <Icon
                  v-if="organizationError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <select
                  name=""
                  id="organization"
                  class="w-full"
                  v-model="organization"
                >
                  <option
                    v-for="option in organizationOptions"
                    :value="option.value"
                  >
                    {{ option.label }}
                  </option>
                </select>
              </div>
              <span class="text-error" v-if="organizationError.length">
                {{ organizationError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="message">
                Personalized Message
                <span class="text-text-muted">(optional)</span>
              </label>

              <div
                class="border-border-muted relative w-full rounded-lg border pb-10"
              >
                <span
                  :class="[
                    { 'text-red-500': message.length > messageMaxLength },
                    { 'text-text-muted': message.length <= messageMaxLength },
                    'absolute right-4 bottom-3 text-sm',
                  ]"
                  >{{ message.length }} / {{ messageMaxLength }}</span
                >
                <textarea
                  v-model="message"
                  :class="['w-full px-4 py-2 outline-none']"
                  id="text"
                  placeholder="Welcome to our support team! We're excited to have you on board."
                  rows="5"
                ></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="w-120">
        <div class="bg-card-bg border-border-muted rounded-md border p-6">
          <h2 class="mb-4 text-lg font-medium">Roles Overview</h2>

          <div class="mb-8 flex flex-col gap-6">
            <RoleInfo
              icon="heroicons:user"
              iconBG="bg-primary"
              title="Administrator"
              description="Full access to all features, settings, and team management."
            />
            <RoleInfo
              icon="heroicons:user"
              iconBG="bg-blue-400"
              title="Support Agent"
              description="Manage and respond to tickets. Limited access to settings."
            />
            <RoleInfo
              icon="heroicons:user"
              iconBG="bg-green-400"
              title="Client"
              description="Create and track their own tickets. Limited to their organization."
            />
          </div>

          <InfoCard
            title="How invitations work"
            description="The invited user will receive an e-mail with a secure link to accept the invitation and set up their account."
          />
        </div>
      </div>
    </div>
  </div>

  <div
    class="border-border-muted mt-auto flex justify-end gap-4 border-t px-8 py-4"
  >
    <nuxt-link
      to="/teams"
      class="border-border-muted cursor-pointer rounded-md border px-8 py-3 font-medium"
    >
      <span>Cancel</span>
    </nuxt-link>
    <button
      @click="inviteUser"
      :disabled="loading"
      class="bg-primary hover:bg-primary-hover cursor-pointer rounded-md px-8 py-3 font-medium"
    >
      <span v-if="loading" class="flex items-center justify-center gap-2">
        <Icon name="tabler:loader" class="animate-spin text-lg" />
        <span>Sending invitation...</span>
      </span>
      <span v-else class="flex items-center justify-center gap-2">
        <Icon name="heroicons:paper-airplane" class="text-lg" />
        <span>Send invitation</span>
      </span>
    </button>
  </div>
</template>

<script setup>
const roleOptions = [
  {
    key: "Client",
    value: "Client",
    info: "Clients can create and track tickets for their organization.",
  },
  {
    key: "Support Agent",
    value: "Support Agent",
    info: "Support agents can manage support tickets and communicate with clients.",
  },
  {
    key: "Admin",
    value: "Admin",
    info: "Admins can manage users, organizations, tickets, and audit logs.",
  },
];

const { data: organizationOptions } = await useAsyncData(
  "organizationOptions",
  async () => {
    const response = await useApi("/organizations/minimal");

    if (!response) {
      return [{ label: "Please select an Organization", value: 0 }];
    }

    if (!response.ok) {
      return [{ label: "Please select an Organization", value: 0 }];
    }

    const json = await response.json();

    return [
      { label: "Please select an Organization", value: 0 },
      ...json.data.map((organization) => ({
        label: organization.name,
        value: organization.id,
      })),
    ];
  },
);

const loading = ref(false);

const name = ref("");
const email = ref("");
const role = ref(roleOptions[0].value);
const organization = ref(0);
const message = ref("");

const messageMaxLength = ref(300);

const generalError = ref("");

const nameError = ref("");
const emailError = ref("");
const roleError = ref("");
const organizationError = ref("");

const roleMessage = computed(
  () => roleOptions.find((r) => r.value == role.value).info,
);

const inviteUser = async () => {
  loading.value = true;

  // Create organization
  const response = await useApi("/users/invite", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },

    credentials: "include",

    body: JSON.stringify({
      // Add org if chosen
      ...(organization.value ? { organization_id: organization.value } : {}),

      name: name.value,
      email: email.value,
      role: role.value,
      message: message.value,
    }),
  });

  if (!response.ok) {
    if (response.status == 500) {
      nameError.value = "";
      emailError.value = "";
      roleError.value = "";
      organizationError.value = "";
      generalError.value = "Something went wrong. Please try again later.";
    }

    if (response.status == 422) {
      generalError.value = "The form had some errors. Please try again.";

      const data = await response.json();
      const errors = data.errors;

      if (Object.keys(errors).length) {
        if (errors["name"]) {
          nameError.value = errors["name"][0];
        } else {
          nameError.value = "";
        }

        if (errors["email"]) {
          emailError.value = errors["email"][0];
        } else {
          emailError.value = "";
        }

        if (errors["role"]) {
          roleError.value = errors["role"][0];
        } else {
          roleError.value = "";
        }

        if (errors["organization"]) {
          organizationError.value = errors["organization"][0];
        } else {
          organizationError.value = "";
        }
      }
    }

    loading.value = false;

    return;
  }

  generalError.value = "";
  nameError.value = "";
  emailError.value = "";
  roleError.value = "";
  organizationError.value = "";

  loading.value = false;

  navigateTo("/team/invite");
};
</script>
