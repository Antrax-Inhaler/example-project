<script lang="ts">
import { IMenuItem } from '#CommonJs/Contracts/IMenuItem'
import { defineComponent, PropType, Ref, ref, toRef, watch } from 'vue'

export default defineComponent({

    props: {
        title: {
            type: String,
            default: ''
        },

        menuItems: {
            type: Array as PropType<IMenuItem[]>,
            default: () => []
        },

        fullPath: {
            type: String,
            required: true,
        }
    },

    setup (props)
    {

        const selectedMenuItem: Ref<IMenuItem> = ref(props.menuItems[0])
        const menuItems = toRef(props, 'menuItems') as Ref<IMenuItem[]>

        watch(() => props.fullPath, (newPath) => {
            selectedMenuItem.value = menuItems.value.find(item => item.path === newPath) ?? menuItems.value[0]
        }, { immediate: true })


        return {
            selectedMenuItem
        }
    }
})

</script>

<template>
    <div class="sidebar-main-menu show">
        <div id="two-col-menu" class="h-100" data-simplebar="init">
            <div class="simplebar-wrapper" style="margin: 0;">
                <div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask">
                    <div class="simplebar-offset" style="right: 0; bottom: 0;">
                        <div class="simplebar-content-wrapper" style="height: 100%; overflow: hidden;">
                            <div class="simplebar-content" style="padding: 0;">
                                <div id="dashboard" class="twocolumn-menu-item menuitem-active d-block">
                                    <div class="title-box show">
                                        <h5 class="menu-title">{{ title }}</h5>
                                        <ul class="nav flex-column">
                                            <li v-for="menuItem in menuItems" :key="menuItem.path" class="nav-item" :class="{'menuitem-active': menuItem.path === selectedMenuItem.path}">
                                                <router-link class="nav-link" :class="{active: menuItem.path === selectedMenuItem.path}" :to="menuItem.path">
                                                    {{ menuItem.name }}
                                                </router-link>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><div class="simplebar-placeholder" style="width: auto; height: 155px;"></div>
            </div>
            <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                <div class="simplebar-scrollbar" style="width: 0; display: none;"></div>
            </div>
            <div class="simplebar-track simplebar-vertical" style="visibility: hidden;">
                <div class="simplebar-scrollbar" style="height: 0; display: none; transform: translate3d(0, 0, 0);"></div>
            </div>
        </div>
    </div>
</template>

<style lang="scss" scoped>

</style>
