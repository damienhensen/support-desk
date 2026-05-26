export const useApi = async (url, options = {}) => {
  const config = useRuntimeConfig();
  const fullUrl = config.public.apiBase + url;

  let response = await fetch(fullUrl, {
    ...options,
    credentials: "include",
    headers: {
      Accept: "application/json",
      ...(options.headers || {}),
    },
  });

  // CSRF expired
  if (response.status === 419) {
    await fetch("/sanctum/csrf-cookie", {
      credentials: "include",
    });

    response = await fetch(fullUrl, {
      ...options,
      credentials: "include",
      headers: {
        Accept: "application/json",
        ...(options.headers || {}),
      },
    });
  }

  // Unauthenticated
  if (response.status === 401) {
    const route = useRoute();
    if (!["/"].includes(route.path)) {
        navigateTo("/");
        return null;
    }
  }

  return response;
};
