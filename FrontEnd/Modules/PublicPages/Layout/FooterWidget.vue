<script lang="ts">
import { defineComponent } from 'vue'

export default defineComponent({
    props: {
        title: {
            type: String,
            required: true,
        },
    },
})
</script>

<template>
  <div class="widget">
    <h4 class="footer-title">
      {{ title }}
    </h4>
    <!-- <hr class="bg-primary mb-10 mt-0 d-inline-block mx-auto w-60"> -->
    <slot></slot>
  </div>
</template>
