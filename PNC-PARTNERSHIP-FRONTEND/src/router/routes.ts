import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
  {
    path: "/",
    redirect: "/login",
  },
  {
    path: "/login",
    name: "Login",
    component: () => import("../features/auth/views/LoginView.vue"),
    meta: { requiresAuth: false },
  },
  {
    path: "/forgot-password",
    redirect: () => ({ path: "/login", query: { mode: "forgot" } }),
  },
  {
    path: "/:pathMatch(.*)*",
    redirect: "/login",
  },
  {
    path: "/dashboard",
    component: () => import("../layouts/Dashboardlayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Dashboard",
        component: () =>
          import("../features/dashboard/views/DashboardView.vue"),
      },
    ],
  },
  {
    path: "/partnerships",
    component: () => import("../layouts/PartnershipLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Partnerships",
        component: () =>
          import("../features/partners/views/PartnershipsView.vue"),
      },
    ],
  },
  {
    path: "/agreements",
    component: () => import("../layouts/AgreementLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Agreements",
        component: () =>
          import("../features/agreements/views/AgreementsView.vue"),
      },
    ],
  },
  {
    path: "/contacts",
    component: () => import("../layouts/ContactLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Contacts",
        component: () => import("../features/contacts/views/ContactsView.vue"),
      },
    ],
  },
  {
    path: "/users",
    component: () => import("../layouts/UsermanagementLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Users",
        component: () => import("../features/users/views/UsersManagementView.vue"),
      },
    ],
  },
  {
    path: "/roles",
    component: () => import("../layouts/UsermanagementLayout.vue"),
    meta: { layout: "admin", requiresAuth: true, permissions: ["role.view", "view-roles"] },
    children: [
      {
        path: "",
        name: "Roles",
        component: () =>
          import("../features/roles/views/RolesManagementView.vue"),
      },
    ],
  },
  {
    path: "/activities",
    component: () => import("../layouts/ActivityLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Activities",
        component: () =>
          import("../features/activities/views/ActivitiesView.vue"),
      },
      {
        path: "partner/:id",
        name: "PartnerDetail",
        component: () =>
          import("../features/activities/views/PartnerDetailView.vue"),
        props: true,
      },
    ],
  },
  {
    path: "/analytics",
    component: () => import("../layouts/AnalyticsLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Analytics",
        component: () => import("../features/analytics/views/AnalyticsView.vue"),
      },
    ],
  },
  {
    path: "/profile",
    component: () => import("../layouts/AdminLayout.vue"),
    meta: { layout: "admin", requiresAuth: true },
    children: [
      {
        path: "",
        name: "Profile",
        component: () => import("../features/profile/views/ProfileView.vue"),
      },
    ],
  },

  {
    path: "/settings",
    redirect: "/profile",
  },
];

export default routes;
