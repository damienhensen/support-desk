export const useApi = async (url, options = {}) => {
  let response = await fetch(url, {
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

    response = await fetch(url, {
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
        navigateTo("/login");
        return null;
    }
  }

  return response;
};
