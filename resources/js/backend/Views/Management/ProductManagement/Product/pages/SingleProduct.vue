<template>
  <div class="d-flex justify-content-center py-5">
    <span class="spinner-border" role="status" aria-label="Loading product"></span>
  </div>
</template>

<script>
import axios from "axios";

/** Basic sells one product: open its edit form (or the create form if there is none yet). */
export default {
  async created() {
    let slug = null;
    try {
      const res = await axios.get("products?limit=1&status=active&sort_by_col=id&sort_type=asc");
      slug = res.data?.data?.data?.[0]?.slug ?? null;
    } catch (e) {
      console.warn("Failed to load the product", e);
      return this.$router.replace({ name: "AllProduct" });
    }
    this.$router.replace(slug ? { name: "EditProduct", params: { id: slug } } : { name: "CreateProduct" });
  },
};
</script>
