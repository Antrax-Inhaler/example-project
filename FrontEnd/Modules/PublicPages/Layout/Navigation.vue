<script lang="ts">
import { defineComponent, onMounted, onUnmounted, reactive, ref, watch } from 'vue'
import PlansPricesIcon from '#Icons/regular/cart-shopping-sharp.svg'
import ChatboxIcon from '#Icons/regular/chatbox-outline.svg'
import NewsIcon from '#Icons/regular/news.svg'
import PalleteSharpIcon from '#Icons/regular/palette-sharp.svg'
import PhoneIcon from '#Icons/regular/phone-alt.svg'
import RibbonIcon from '#Icons/regular/ribbon-outline.svg'
import StarsSharpLightIcon from '#Icons/sharp-light/stars.svg'
import HomeIcon from '#Icons/solid/home-outline.svg'
import PeopleIcon from '#Icons/solid/people-outline.svg'
import SearchIcon from '#Icons/solid/search-outline.svg'
import menuItems from '../Menu/MenuItems'
import AccountMenu from './AccountMenu.vue'


function useNavigation ()
{
    const isScrolled = ref<boolean>(false)
    const isDropdownMenuShown = ref<boolean>(false)
    const togglingMenu = ref<boolean>(false)

    function onScroll () {
        // set isScrolled to true if scrollTop is greater than 50
        isScrolled.value = window.scrollY >= 50
    }

    function toggleDrowpdownMenu (newVal: boolean) {
        togglingMenu.value = true

        setTimeout(() => {
            isDropdownMenuShown.value = newVal
            togglingMenu.value = false
        }, 50)
    }

    return { isScrolled, onScroll, isDropdownMenuShown, togglingMenu, toggleDrowpdownMenu }
}


export default defineComponent({
    components: {
        'account-menu': AccountMenu,
    },
    setup ()
    {
        const { isScrolled, onScroll, isDropdownMenuShown, togglingMenu, toggleDrowpdownMenu } = useNavigation()

        const sticky = ref(false)

        onMounted(() => {
            window.addEventListener('scroll', onScroll)


        })

        onUnmounted(() => {
            window.removeEventListener('scroll', onScroll)
        })

        return {
            isScrolled, onScroll, isDropdownMenuShown, togglingMenu, toggleDrowpdownMenu, sticky,
            HomeIcon, SearchIcon, PeopleIcon, PlansPricesIcon, ChatboxIcon, RibbonIcon, NewsIcon, PhoneIcon, PalleteSharpIcon, StarsSharpLightIcon,
            menuItems: reactive(menuItems),
        }
    },
})
</script>

<template>
    <nav ref="nav" class="nav nav-dark nav-transparent core-nav nav-core-sticky is-home" :class="{ 'is-scrolled': isScrolled, 'open-responsive open-dropdown': isDropdownMenuShown, 'toggling': togglingMenu }">
        <div class="nav__container container">
            <div class="nav-header">
                <router-link to="/" class="brand">
                    <s-img src="pages/Web-Graphics.svg" alt="" />
                </router-link>

                <button class="toggle-bar core-nav-toggle" @click="toggleDrowpdownMenu(!isDropdownMenuShown)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#fff" class="bi bi-list" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                    </svg>
                </button>
            </div>
            <!-- @blur.capture="toggleDrowpdownMenu(false)" -->
            <div class="wrap-core-nav-list" @blur.capture="toggleDrowpdownMenu(false)">
                <ul class="menu core-nav-list">
                    
                </ul>
            </div>

            <div>
                <account-menu />
            </div>
        </div>
    </nav>
    <!-- <div class="dropdown-overlay" :class="{ 'open-dropdown': isDropdownMenuShown }"></div> -->
</template>
