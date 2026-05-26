<template>
  <div class="flex flex-col p-8">
    <h1 class="mb-2 text-4xl font-medium">Create Organization</h1>
    <p class="text-text-muted mb-4">
      Create a new client organization. Orgfanizations help you group client
      users and their tickets.
    </p>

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
                  v-if="websiteError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="website"
                  :class="[
                    {
                      'border-border-muted pr-4': !websiteError.length,
                      'border-error-border pr-12': websiteError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="text"
                  id="website"
                  placeholder="https://www.example.com"
                />
              </div>
              <span class="text-error" v-if="websiteError.length">
                {{ websiteError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="industry"
                >Industry <span class="text-text-muted">(optional)</span></label
              >

              <div
                class="border-border-muted relative w-full rounded-lg border py-2 pr-4 pl-12 outline-none"
              >
                <Icon
                  name="heroicons:building-office"
                  class="absolute top-1/2 left-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <select name="" id="industry" class="w-full" v-model="industry">
                  <option value="0" selected>Select industry</option>
                  <option value="1">Technology</option>
                  <option value="2">Healthcare</option>
                  <option value="3">Finance</option>
                  <option value="4">Education</option>
                  <option value="5">Retail</option>
                  <option value="6">Manufacturing</option>
                  <option value="7">Construction</option>
                  <option value="8">Hospitality</option>
                  <option value="9">Government / Public Sector</option>
                  <option value="10">Nonprofit</option>
                  <option value="11">Professional Services</option>
                  <option value="12">Logistics / Transportation</option>
                  <option value="13">Real Estate</option>
                  <option value="14">Media / Entertainment</option>
                  <option value="15">Other</option>
                  <option value="16">Unknown</option>
                </select>
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <label for="size"
                >Company Size
                <span class="text-text-muted">(optional)</span></label
              >

              <div
                class="border-border-muted relative w-full rounded-lg border py-2 pr-4 pl-12 outline-none"
              >
                <Icon
                  name="heroicons:user-group"
                  class="absolute top-1/2 left-4 -translate-y-1/2 cursor-pointer text-2xl"
                />
                <select name="" id="size" class="w-full" v-model="size">
                  <option value="0" selected>Select size</option>
                  <option value="1">1-10</option>
                  <option value="2">11-50</option>
                  <option value="3">51-200</option>
                  <option value="4">201-500</option>
                  <option value="5">501-1000</option>
                  <option value="6">1000+</option>
                  <option value="7">Unknown</option>
                </select>
              </div>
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
                      'text-red-500': description.length > descriptionLength,
                    },
                    {
                      'text-text-muted':
                        description.length <= descriptionLength,
                    },
                    'absolute right-4 bottom-3 text-sm',
                  ]"
                  >{{ description.length }} / {{ descriptionLength }}</span
                >
                <textarea
                  v-model="description"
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
                  v-if="contactName.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="organizationName"
                  :class="[
                    {
                      'border-border-muted pr-4': !contactName.length,
                      'border-error-border pr-12': contactName.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="text"
                  id="contactName"
                  placeholder="e.g. Jane Smith"
                />
              </div>
              <span class="text-error" v-if="contactName.length">
                {{ contactName }}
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
              <label for="phone"
                >Phone <span class="text-text-muted">(optional)</span></label
              >

              <div class="relative w-full">
                <Icon
                  v-if="phoneError.length"
                  name="heroicons:exclamation-circle"
                  class="text-error absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-2xl"
                />

                <input
                  v-model="phone"
                  :class="[
                    {
                      'border-border-muted pr-4': !phoneError.length,
                      'border-error-border pr-12': phoneError.length,
                    },
                    'w-full rounded-lg border py-2 pl-4 outline-none',
                  ]"
                  type="tel"
                  id="phone"
                  placeholder="e.g. +31 (6) 123 456 78"
                />
              </div>
              <span class="text-error" v-if="phoneError.length">
                {{ phoneError }}
              </span>
            </div>

            <div class="flex flex-col gap-2">
              <label for="phone"
                >Job Title
                <span class="text-text-muted">(optional)</span></label
              >

              <div class="relative w-full">
                <input
                  v-model="job"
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
const loading = ref(false);

const organizationName = ref("");
const website = ref("");
const industry = ref(0);
const size = ref(0);
const description = ref("");

const contactName = ref("");
const email = ref("");
const phone = ref("");
const job = ref("");

const descriptionLength = ref(500);

const websiteError = ref("");
const organizationNameError = ref("");

const contactNameError = ref("");
const emailError = ref("");
const phoneError = ref("");
</script>
