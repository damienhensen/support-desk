<template>
  <div class="flex flex-col gap-4 p-4">
    <div class="flex items-center justify-between">
      <div class="flex flex-col">
        <h1 class="mb-2 text-4xl font-medium">Tickets</h1>
        <p class="text-text-muted">View and manage all support tickets.</p>
      </div>

      <nuxt-link
        to="/tickets/create"
        class="bg-primary hover:bg-primary-hover cursor-pointer rounded-md px-8 py-3 font-medium"
      >
        <span class="flex items-center justify-center gap-2">
          <Icon name="heroicons:plus" class="text-xl" />
          <span>Create ticket</span>
        </span>
      </nuxt-link>
    </div>

    <div class="flex justify-end gap-2">
      <div class="relative w-full transition-all duration-500">
        <Icon
          name="heroicons:magnifying-glass"
          class="text-text-muted absolute top-1/2 left-4 -translate-y-1/2 text-2xl"
        />

        <input
          v-model="query"
          class="border-border-muted w-full rounded-lg border py-2 pr-4 pl-12 outline-none"
          type="text"
          placeholder="Search tickets by title, ID or client..."
        />
      </div>
      <div
        class="border-border-muted relative rounded-lg border px-4 py-2 outline-none"
      >
        <select v-model="status" name="" id="status" class="pr-4">
          <option value="">Status</option>
          <option v-for="status in statusList" :value="status">
            {{ status }}
          </option>
        </select>
      </div>
      <div
        class="border-border-muted relative rounded-lg border px-4 py-2 outline-none"
      >
        <select v-model="priority" name="" id="priority" class="pr-4">
          <option value="">Priority</option>
          <option v-for="priority in priorityList" :value="priority">
            {{ priority }}
          </option>
        </select>
      </div>
      <div
        class="border-border-muted relative rounded-lg border px-4 py-2 outline-none"
      >
        <select name="" id="assignee" class="pr-4">
          <option value="">Assignee</option>
        </select>
      </div>
      <div
        class="border-border-muted relative rounded-lg border px-4 py-2 outline-none"
      >
        <select name="" id="organization" class="pr-4">
          <option value="">Organization</option>
        </select>
      </div>
    </div>

    <div class="border-border-muted flex items-center gap-4 border-t pt-4">
      <p class="text-text-muted">123 tickets found</p>
      <button class="flex cursor-pointer items-center justify-center">
        <Icon name="heroicons:arrow-path" class="text-xl" />
      </button>
    </div>

    <!-- Probably gotta be scrollable -->
    <!-- Switch to cards on mobile -->
    <!-- Add card option on desktop -->
    <div class="border-border-muted overflow-hidden rounded-md border">
      <div class="overflow-x-auto">
        <table class="text-text-muted w-full min-w-275 text-left text-sm">
          <thead
            class="border-border-muted bg-card-bg border-b text-xs uppercase"
          >
            <tr>
              <th class="p-2 font-medium">ID</th>
              <th class="p-2 font-medium">Title</th>
              <th class="p-2 font-medium">Client</th>
              <th class="p-2 font-medium">Organization</th>
              <th class="p-2 font-medium">Status</th>
              <th class="p-2 font-medium">Priority</th>
              <th class="p-2 font-medium">Assignee</th>
              <th class="p-2 font-medium">Updated</th>
              <th class="p-2 text-right font-medium">Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr
              class="border-border-muted border-b last:border-b-0"
              v-for="x in 10"
            >
              <td class="p-2 whitespace-nowrap">#TCK-0001</td>

              <td class="text-text-main p-2">Cannot access dashboard</td>

              <td class="p-2 whitespace-nowrap">Micheal Brown</td>
              <td class="p-2 whitespace-nowrap">Warner Bros.</td>
              <td class="p-2 whitespace-nowrap">
                <StatusLabel status="Open" />
              </td>
              <td class="p-2 whitespace-nowrap">
                <PriorityLabel priority="Low" />
              </td>
              <td class="text-text-main p-2 whitespace-nowrap">James L.</td>
              <td class="p-2 whitespace-nowrap">15m ago</td>

              <td class="p-2 text-right">
                <button class="hover:bg-card-bg cursor-pointer rounded p-1">
                  <Icon name="heroicons:ellipsis-vertical" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="flex items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <p class="text-text-muted">Show</p>
        <div
          class="border-border-muted relative rounded-lg border py-2 pr-2 pl-4 outline-none"
        >
          <select v-model="perPage" name="" id="per_page" class="pr-2">
            <option v-for="value in pageOptions" :value="value">
              {{ value }}
            </option>
          </select>
        </div>
        <p class="text-text-muted">per page</p>
      </div>
      <Pagination
        :currentPage="page"
        :totalPages="13"
        @change="page = $event"
      />
    </div>
  </div>
</template>

<script setup>
const statusList = ["Open", "In Progress", "Waiting", "Resolved", "Closed"];
const priorityList = ["Low", "Medium", "High", "Urgent"];
const pageOptions = [5, 10, 25, 50, 100];

const query = ref("");
const status = ref("");
const priority = ref("");
const perPage = ref(10);
const page = ref(1);
</script>
