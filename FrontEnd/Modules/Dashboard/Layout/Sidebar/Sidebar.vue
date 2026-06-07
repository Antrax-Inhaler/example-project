<script lang="ts">
import { IMenuItem } from '#CommonJs/Contracts/IMenuItem'
import DashboardIcon from '#Icons/regular/dashboard.svg'
import UsersIcon from '#Icons/regular/users.svg'
import { computed, defineComponent, Ref, ref, shallowRef, watch } from 'vue'
import { useRoute } from 'vue-router'
import sideMenuItems from '../../Menu/MenuItems'
import SideMenu from './SideMenu.vue'

export default defineComponent ({
    components: {
        SideMenu
    },

    setup ()
    {
        const menuItems = shallowRef(sideMenuItems)
        const selectedMenuItem: Ref<IMenuItem> = ref(menuItems.value[0])

        const route = useRoute()
        const fullPath = computed(() => route.fullPath)


        // If route /admin/users/rules is opened, we want to find the menu item /admin/users and not /admin which is first in the array
        watch(() => route.fullPath, () => {
            const _selectedMenuItem = menuItems.value.find(item => route.fullPath === item.path)
            if (_selectedMenuItem) {
                selectedMenuItem.value = _selectedMenuItem
            }
            else {
                selectedMenuItem.value = menuItems.value.find(item => route.fullPath.startsWith(item.path) && (item.path.match(/\//g) || []).length > 1) ?? menuItems.value[0]
            }
        }, { immediate: true })

        return {
            menuItems, selectedMenuItem, fullPath,
            DashboardIcon, UsersIcon,
        }
    }
})
</script>

<template>
    <div class="left-side-menu show">
        <div class="h-100">
            <div class="sidebar-content menuitem-active">
                <div class="sidebar-icon-menu h-100" data-simplebar="init">
                    <div class="simplebar-wrapper" style="margin: 0 0 -20px;">
                        <div class="simplebar-height-auto-observer-wrapper">
                            <div class="simplebar-height-auto-observer"></div>
                        </div>
                        <div class="simplebar-mask">
                            <div class="simplebar-offset" style="right: 0; bottom: 0;">
                                <div class="simplebar-content-wrapper" style="height: 100%; overflow: hidden;">
                                    <div class="simplebar-content" style="padding: 0 0 20px;">
                                        <router-link to="/admin" class="logo">
                                            <span>
                                                <s-img src="global/wg-admin-logo.svg" alt="example-project.net logo" height="28" />
                                            </span>
                                        </router-link>
                                        <nav id="two-col-sidenav-main" class="nav flex-column">
                                            <router-link
                                                v-for="menu in menuItems"
                                                :key="menu.name"
                                                :to="menu.path"
                                                :title="menu.name"
                                                class="nav-link"
                                                :class="{active: selectedMenuItem.path === menu.path }"
                                            >
                                                <FAIcon :icon="menu.icon" height="30px" stroke="#ffffff" fill="#ffffff" />
                                            </router-link>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="simplebar-placeholder" style="width: auto; height: 540px;" ></div>
                    </div>
                </div>

                <side-menu :full-path="fullPath" :title="selectedMenuItem.subMenuTitle" :menu-items="selectedMenuItem.subMenu" />

                <div class="clearfix"></div>
            </div>
            <!-- End Sidebar -->
        </div>
        <!-- Sidebar -left -->
    </div>
</template>
