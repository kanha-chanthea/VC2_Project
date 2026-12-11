<template>
  <slot v-if="hasAccess" />
</template>

<script setup lang="ts">
import { computed } from "vue";
import { usePermissionStore } from "../../stores/permission";

const props = defineProps({
  /**
   * Single permission to check.
   * @example "partner.create"
   */
  permission: {
    type: String,
    default: null,
  },
  /**
   * Multiple permissions to check.
   * Used together with `mode`.
   * @example ["partner.update", "partner.delete"]
   */
  permissions: {
    type: Array as () => string[],
    default: null,
  },
  /**
   * Check mode when multiple permissions are provided.
   * - "any" (default): user needs at least one matching permission
   * - "all": user needs ALL permissions
   */
  mode: {
    type: String as () => "any" | "all",
    default: "any",
  },
});

const permissionStore = usePermissionStore();

const hasAccess = computed(() => {
  // Single permission check
  if (props.permission) {
    return permissionStore.hasPermission(props.permission);
  }

  // Multiple permissions check
  if (props.permissions && props.permissions.length > 0) {
    if (props.mode === "all") {
      return permissionStore.hasAllPermissions(props.permissions);
    }
    return permissionStore.hasAnyPermission(props.permissions);
  }

  // No permission required — render by default
  return true;
});
</script>
