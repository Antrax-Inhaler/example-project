<script lang="ts">
import 'element-plus/theme-chalk/src/message.scss'
import { defineComponent, onBeforeMount, onMounted, ref } from 'vue'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import Navigation from '#Pages/Layout/Navigation.vue'
import Footer from './Footer.vue'

export default defineComponent({
    components: {
        'ywg-footer': Footer,
        'header-navigation': Navigation,
    },

    async setup () {
        onMounted(() => {
            const eventBus = useEventBus < IAlert > ('alert/userMessage')
            eventBus.on(({ type, message }) => {
                ElMessage({
                    message,
                    type
                })
            })
        })

        // this prevents rendering of the page without loaded styles
        const loaded = ref(false)
        onBeforeMount(() => {
            loaded.value = true
        })

        return {
            loaded
        }
    }
})
</script>

<template>
  <div class="theme-primary core-content">
    <div class="main-content min-vh-100" data-overlay-light="7">
      <header-navigation />

      <div class="page-content">
        <router-view />
      </div>
    </div>

    <ywg-footer />
  </div>
</template>
