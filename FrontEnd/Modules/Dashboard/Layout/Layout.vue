<script lang="ts">
import 'element-plus/theme-chalk/src/message.scss'
import { ElMessage } from 'element-plus'
import { defineComponent } from 'vue'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import Footer from '#Modules/Dashboard/Layout/Footer/Footer.vue'
import MainContent from '#Modules/Dashboard/Layout/MainContent.vue'
import Navbar from '#Modules/Dashboard/Layout/Navbar/Navbar.vue'
import Sidebar from '#Modules/Dashboard/Layout/Sidebar/Sidebar.vue'

export default defineComponent({
    components: {
      sidebar: Sidebar,
      navbar: Navbar,
      ywgFooter: Footer,
      mainContent: MainContent,
    },

    async setup ()
    {
        const eventBus = useEventBus<IAlert>('alert/userMessage')

        eventBus.on((event: IAlert) => {
            ElMessage({
                message: event.message,
                type: event.type
            })
        })
    }
})
</script>

<template>
    <div
        id="dashboard"
        class="dashboard"
        data-layout-mode="two-column"
        data-sidebar-size="default"
        data-sidebar-color="light"
        data-layout-width="fluid"
        data-layout-menu-position="fixed"
        data-sidebar-showuser="false"
        data-topbar-color="light"
    >
        <client-only>
            <navbar />
            <sidebar />

            <main-content />

            <ywg-footer />
        </client-only>
    </div>
</template>

<style lang="scss">
.dashboard {
    position: relative;
    overflow: hidden;
    height: 100%;
    min-height: 100vh;
    width: 100%;
}

.h-100 {
    height: 100% !important;
}
</style>
