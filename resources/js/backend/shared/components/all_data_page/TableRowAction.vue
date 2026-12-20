<template>
  <ui-dropdown floating align="end" menu-class="row-actions-menu">
    <template #trigger="{ open }">
      <button
        type="button"
        class="row-action-btn"
        :class="{ 'is-open': open }"
        aria-label="Row actions"
        title="Actions"
      >
        <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
      </button>
    </template>

    <details-btn :item="item" />
    <edit :item="item" />
    <status-button :item="item" />
    <slot />
    <div class="dropdown-divider"></div>
    <delete-restore :item="item" />
    <destroy :item="item" />
  </ui-dropdown>
</template>

<script>
import Details from "./action_buttons/Details.vue";
import Edit from "./action_buttons/Edit.vue";
import StatusButton from "./action_buttons/StatusButton.vue";
import DeleteRestore from "./action_buttons/DeleteRestore.vue";
import Destroy from "./action_buttons/Destroy.vue";

/**
 * Per-row action menu. Teleported to <body> so it isn't clipped by the
 * scrolling table. Extra module actions can be passed through the default slot.
 */
export default {
  props: {
    item: {
      type: Object,
      default: () => ({}),
    },
  },
  components: {
    DetailsBtn: Details,
    Edit,
    StatusButton,
    Destroy,
    DeleteRestore,
  },
};
</script>
