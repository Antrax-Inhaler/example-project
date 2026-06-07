<script lang="ts">
import { computed, defineComponent } from 'vue'
import BellIcon from '#Icons/regular/bell.svg'
import CaretIcon from '#Icons/regular/caret.svg'
import HamburgerMenuIcon from '#Icons/regular/hamburger-menu.svg'
import { useUserStore } from '#Modules/Users/Store'


export default defineComponent({
    setup ()
    {
        const userStore = useUserStore()

        return {
            currentUser: computed(() => userStore.currentUser),
            BellIcon, CaretIcon, HamburgerMenuIcon
        }
    }
})
</script>


<template>
  <div class="navbar-custom">
    <div class="container-fluid">
      <ul class="list-unstyled topnav-menu float-end mb-0">
        <li class="dropdown notification-list topbar-dropdown">
          <a
            class="nav-link dropdown-toggle waves-effect waves-light"
            href="#"
            role="button"
          >
            <FAIcon :icon="BellIcon" title="Notifications" />
            <span class="badge bg-danger rounded-circle noti-icon-badge">0</span>
          </a>
        </li>
      </ul>

      <div class="logo-box">
        <a href="/" class="logo logo-dark text-center">
          <h1 class="logo-lg">
            YWG
          </h1>
        </a>
      </div>

      <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
        <li>
          <button class="button-menu-mobile waves-effect waves-light">
            <FAIcon :icon="HamburgerMenuIcon"/>
          </button>
        </li>
      </ul>
      <div class="clearfix"></div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import "#SCSS/Admin/Settings";
@import "#ThemeAdmin/structure/topbar";


a {
    text-decoration: none;
}
</style>
