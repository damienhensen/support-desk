<template>
  <div class="flex flex-col p-8">
    <h1 class="mb-2 text-4xl font-medium">Create Organization</h1>
    <p class="text-text-muted mb-4">
      Create a new client organization. Organizations help you group client
      users and their tickets.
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

    <div class="flex flex-col gap-4 xl:flex-row">
      <div class="flex flex-1 flex-col gap-4">
        <div class="bg-card-bg border-border-muted rounded-md border p-6">
          <h2 class="mb-4 text-lg font-medium">Organization Details</h2>

          <form class="flex flex-col gap-4">
            <div class="flex flex-col gap-2">
              <label for="organization">Organization Name</label>

              <div class="relative w-full">
                <Icon
                  v-if="organizationNameError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="organizationName"
                  :class="[
                    {
                      'border-border-muted pr-4': !organizationNameError.length,
                      'border-error-border pr-12': organizationNameError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="text"
                  id="organization"
                  placeholder="e.g. ACME Corporation"
                />
              </div>
              <span class="text-error" v-if="organizationNameError.length">
                {{ organizationNameError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="website"
                >Website <span class="text-text-muted">(optional)</span></label
              >

              <div class="relative w-full">
                <Icon
                  v-if="organizationWebsiteError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="organizationWebsite"
                  :class="[
                    {
                      'border-border-muted pr-4':
                        !organizationWebsiteError.length,
                      'border-error-border pr-12':
                        organizationWebsiteError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="text"
                  id="website"
                  placeholder="https://www.example.com"
                />
              </div>
              <span class="text-error" v-if="organizationWebsiteError.length">
                {{ organizationWebsiteError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="industry"
                >Industry <span class="text-text-muted">(optional)</span></label
              >

              <div
                :class="[
                  {
                    'border-border-muted pr-4':
                      !organizationIndustryError.length,
                    'border-error-border pr-12':
                      organizationIndustryError.length,
                  },
                  'relative w-full rounded-lg border py-2 pl-12 outline-none',
                ]"
              >
                <Icon
                  name="heroicons:building-office"
                  class="absolute top-1/2 left-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <Icon
                  v-if="organizationIndustryError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <select
                  name=""
                  id="industry"
                  class="w-full"
                  v-model="organizationIndustry"
                >
                  <option
                    v-for="option in industryOptions"
                    :value="option.value"
                  >
                    {{ option.key }}
                  </option>
                </select>
              </div>
              <span class="text-error" v-if="organizationIndustryError.length">
                {{ organizationIndustryError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="size"
                >Company Size
                <span class="text-text-muted">(optional)</span></label
              >

              <div
                :class="[
                  {
                    'border-border-muted pr-4': !organizationSizeError.length,
                    'border-error-border pr-12': organizationSizeError.length,
                  },
                  'relative w-full rounded-lg border py-2 pl-12 outline-none',
                ]"
              >
                <Icon
                  name="heroicons:user-group"
                  class="absolute top-1/2 left-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <Icon
                  v-if="organizationSizeError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <select
                  name=""
                  id="size"
                  class="w-full"
                  v-model="organizationSize"
                >
                  <option v-for="option in sizeOptions" :value="option.value">
                    {{ option.key }}
                  </option>
                </select>
              </div>
              <span class="text-error" v-if="organizationSizeError.length">
                {{ organizationSizeError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="message">
                Description
                <span class="text-text-muted">(optional)</span>
              </label>

              <div
                class="border-border-muted relative w-full rounded-lg border pb-10"
              >
                <span
                  :class="[
                    {
                      'text-red-500':
                        organizationDescription.length >
                        organizationDescriptionLength,
                    },
                    {
                      'text-text-muted':
                        organizationDescription.length <=
                        organizationDescriptionLength,
                    },
                    'absolute right-4 bottom-3 text-sm',
                  ]"
                  >{{ organizationDescription.length }} /
                  {{ organizationDescriptionLength }}</span
                >
                <textarea
                  v-model="organizationDescription"
                  :class="['w-full px-4 py-2 outline-none']"
                  id="text"
                  placeholder="Add a brief description about the organization..."
                  rows="5"
                ></textarea>
              </div>
            </div>
          </form>
        </div>

        <div class="bg-card-bg border-border-muted rounded-md border p-6">
          <h2 class="mb-4 text-lg font-medium">Contact Information</h2>

          <form class="grid gap-4 sm:grid-cols-2">
            <div class="flex flex-col gap-2">
              <label for="contactName">Full Name</label>

              <div class="relative w-full">
                <Icon
                  v-if="contactNameError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="contactName"
                  :class="[
                    {
                      'border-border-muted pr-4': !contactNameError.length,
                      'border-error-border pr-12': contactNameError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="text"
                  id="contactName"
                  placeholder="e.g. Jane Smith"
                />
              </div>
              <span class="text-error" v-if="contactNameError.length">
                {{ contactNameError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="email">E-mail Address</label>

              <div class="relative w-full">
                <Icon
                  v-if="contactEmailError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="contactEmail"
                  :class="[
                    {
                      'border-border-muted pr-4': !contactEmailError.length,
                      'border-error-border pr-12': contactEmailError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="email"
                  id="email"
                  placeholder="e.g. jane.smith@example.com"
                />
              </div>
              <span class="text-error" v-if="contactEmailError.length">
                {{ contactEmailError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="phone"
                >Phone <span class="text-text-muted">(optional)</span></label
              >

              <div class="relative w-full">
                <Icon
                  v-if="contactPhoneError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="contactPhone"
                  :class="[
                    {
                      'border-border-muted pr-4': !contactPhoneError.length,
                      'border-error-border pr-12': contactPhoneError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="tel"
                  id="phone"
                  placeholder="e.g. +31 (6) 123 456 78"
                />
              </div>
              <span class="text-error" v-if="contactPhoneError.length">
                {{ contactPhoneError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="phone"
                >Job Title
                <span class="text-text-muted">(optional)</span></label
              >

              <div class="relative w-full">
                <input
                  v-model="contactJobTitle"
                  :class="[
                    'border-border-muted w-full rounded-lg border py-2 pr-4 pl-4 outline-none',
                  ]"
                  type="text"
                  id="job"
                  placeholder="e.g. IT Manager"
                />
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="flex flex-col gap-4 xl:w-120">
        <div class="bg-card-bg border-border-muted rounded-md border p-6">
          <h2 class="mb-4 text-lg font-medium">About Organizations</h2>

          <div class="mb-8 flex flex-col gap-6">
            <RoleInfo
              icon="heroicons:user"
              iconBG="bg-primary"
              title="Group client users"
              description="Add client users to this organization so they can collaborate and track their tickets."
            />
            <RoleInfo
              icon="heroicons:user"
              iconBG="bg-blue-400"
              title="Organize tickets"
              description="All tickets created by users in this organization will be grouped and easy to manage."
            />
            <RoleInfo
              icon="heroicons:user"
              iconBG="bg-green-400"
              title="Control access"
              description="Manage who can view and manage tickets within the organization."
            />
          </div>
        </div>

        <div class="bg-card-bg border-border-muted rounded-md border p-6">
          <h2 class="mb-4 text-lg font-medium">What happens next?</h2>

          <div class="mb-8 flex flex-col gap-6">
            <Step
              step="1"
              description="The organization will be created and added to your list."
            />
            <Step
              step="2"
              description="You can invite client users and assign them to this organization."
            />
            <Step
              step="3"
              description="Client users will be able to create and track tickets for this organization."
            />
          </div>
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
      @click="createOrganization"
      :disabled="loading"
      class="bg-primary hover:bg-primary-hover cursor-pointer rounded-md px-8 py-3 font-medium"
    >
      <span v-if="loading" class="flex items-center justify-center gap-2">
        <Icon name="tabler:loader" class="animate-spin text-lg" />
        <span>Creating organization...</span>
      </span>
      <span v-else class="flex items-center justify-center gap-2">
        <Icon name="heroicons:building-office-2" class="text-lg" />
        <span>Create organization</span>
      </span>
    </button>
  </div>
</template>

<script setup>
const industryOptions = [
  { key: "Select Industry", value: "Unknown" },
  { key: "Technology", value: "Technology" },
  { key: "Healthcare", value: "Healthcare" },
  { key: "Finance", value: "Finance" },
  { key: "Education", value: "Education" },
  { key: "Retail", value: "Retail" },
  { key: "Manufacturing", value: "Manufacturing" },
  { key: "Construction", value: "Construction" },
  { key: "Hospitality", value: "Hospitality" },
  { key: "Government / Public Sector", value: "Government / Public Sector" },
  { key: "Nonprofit", value: "Nonprofit" },
  { key: "Professional Services", value: "Professional Services" },
  { key: "Logistics / Transportation", value: "Logistics / Transportation" },
  { key: "Real Estate", value: "Real Estate" },
  { key: "Media Entertainment", value: "Media Entertainment" },
  { key: "Other", value: "Other" },
];

const sizeOptions = [
  { key: "Select Size", value: "Unknown" },
  { key: "1-10 Employees", value: "1-10" },
  { key: "11-50 Employees", value: "11-50" },
  { key: "51-200 Employees", value: "51-200" },
  { key: "201-500 Employees", value: "201-500" },
  { key: "501-1000 Employees", value: "501-1000" },
  { key: "1000+ Employees", value: "1000+" },
];

const loading = ref(false);

const organizationName = ref("");
const organizationWebsite = ref("");
const organizationIndustry = ref(industryOptions[0].value);
const organizationSize = ref(sizeOptions[0].value);
const organizationDescription = ref("");

const contactName = ref("");
const contactEmail = ref("");
const contactPhone = ref("");
const contactJobTitle = ref("");

const organizationDescriptionLength = ref(500);

const generalError = ref("");

const organizationNameError = ref("");
const organizationWebsiteError = ref("");
const organizationIndustryError = ref("");
const organizationSizeError = ref("");

const contactNameError = ref("");
const contactEmailError = ref("");
const contactPhoneError = ref("");

const createOrganization = async () => {
  loading.value = true;

  // Create organization
  const response = await useApi("/organizations/create", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },

    credentials: "include",

    body: JSON.stringify({
      name: organizationName.value,
      website: organizationWebsite.value,
      industry: organizationIndustry.value,
      size: organizationSize.value,
      description: organizationDescription.value,
      contact_name: contactName.value,
      contact_email: contactEmail.value,
      contact_phone: contactPhone.value,
      contact_job: contactJobTitle.value,
    }),
  });

  if (!response.ok) {
    if (response.status == 500) {
      organizationNameError.value = "";
      organizationWebsiteError.value = "";
      organizationIndustryError.value = "";
      organizationSizeError.value = "";
      contactNameError.value = "";
      contactEmailError.value = "";
      contactPhoneError.value = "";
      generalError.value = "Something went wrong. Please try again later.";
    }

    if (response.status == 422) {
      generalError.value = "The form had some errors. Please try again.";

      const data = await response.json();
      const errors = data.errors;

      if (Object.keys(errors).length) {
        if (errors["name"]) {
          organizationNameError.value = errors["name"][0];
        } else {
          organizationNameError.value = "";
        }

        if (errors["website"]) {
          organizationWebsiteError.value = errors["website"][0];
        } else {
          organizationWebsiteError.value = "";
        }

        if (errors["industry"]) {
          organizationIndustryError.value = errors["industry"][0];
        } else {
          organizationIndustryError.value = "";
        }

        if (errors["size"]) {
          organizationSizeError.value = errors["size"][0];
        } else {
          organizationSizeError.value = "";
        }

        if (errors["contact_name"]) {
          contactNameError.value = errors["contact_name"][0];
        } else {
          contactNameError.value = "";
        }

        if (errors["contact_email"]) {
          contactEmailError.value = errors["contact_email"][0];
        } else {
          contactEmailError.value = "";
        }

        if (errors["contact_phone"]) {
          contactPhoneError.value = errors["contact_phone"][0];
        } else {
          contactPhoneError.value = "";
        }
      }
    }

    loading.value = false;

    return;
  }

  generalError.value = "";
  organizationNameError.value = "";
  organizationWebsiteError.value = "";
  organizationIndustryError.value = "";
  organizationSizeError.value = "";
  contactNameError.value = "";
  contactEmailError.value = "";
  contactPhoneError.value = "";

  loading.value = false;

  await refreshNuxtData("organizationOptions");

  navigateTo("/team/invite");
};
</script>
