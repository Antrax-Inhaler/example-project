<script lang="ts">
import { defineAsyncComponent, defineComponent, provide, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import IApplication from '#Core/Contracts/IApplication'
import { app } from '#IoC/App'
import LayoutPublic from '#Pages/Layout/Layout.vue'

export default defineComponent({
    components: {
        LayoutPublic,
        LayoutAdmin: defineAsyncComponent(() => import('#Modules/Dashboard/Layout/Layout.vue')),
    },

    setup ()
    {
        provide<IApplication>('app', app)

        const route = useRoute()
        const routePath = ref('public')

        function getLayout (routeFullPath: string) {
            if (routeFullPath.startsWith('/admin')) {
                 return 'admin'
            }
            // Fix: Return 'public' instead of 'user' since no 'user' layout exists
            else if (routeFullPath.startsWith('/my-profile')) {
                return 'public'
            }

            return 'public'
        }

        watch(() => route.fullPath, () => {
            routePath.value = getLayout(route.fullPath)
        }, { immediate: true })

        return {
            routePath,
        }
    },
})
</script>

<template>
    <template v-if="routePath === 'public'">
        <Suspense>
            <LayoutPublic />
        </Suspense>
    </template>
    <template v-else-if="routePath === 'admin'">
        <Suspense>
            <LayoutAdmin />
        </Suspense>
    </template>
</template>