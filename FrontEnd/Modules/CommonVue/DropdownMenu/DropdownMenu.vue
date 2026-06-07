<script lang="ts">
import { defineComponent, ref } from 'vue'
import UlIcon from '#Icons/regular/ul.svg'


export default defineComponent({
    props: {
        menuTitle: {
            type: String,
            default: 'MenuTitle',
        },

        isOpen: {
            type: Boolean,
            default: false,
        },

        icon: {
            type: Object,
            default: UlIcon,
        },

        image: {
            type: String,
            default: ''
        }
    },

    emits: ['isOpen'],

    setup ()
    {
        const isOpen = ref(false)

        function toggle () {
            isOpen.value = !isOpen.value
        }

       return {
           toggle
       }
    }
  })
</script>

<template>
    <section>
        <button ref="menu" class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" @click="toggle">
            <img :src="image" alt="user-image" class="rounded-circle">
            <span class="pro-user-name ms-1">
                {{ menuTitle }}
            </span>
        </button>

        <div v-if="isOpen" class="dropdown-menu dropdown-menu-end profile-dropdown show">
            <div v-show="isOpen" class="options"></div>
            <slot></slot>
        </div>
    </section>
</template>


<style lang="scss" scoped>
.navbar-custom .topnav-menu .nav-link {
    padding: 0 15px;
    color: #6c757d;
    min-width: 32px;
    display: block;
    line-height: 70px;
    text-align: center;
    max-height: 70px;
    border: 1px solid white;
    background-color: white;
}

.dropdown-toggle {
    white-space: nowrap;
}
.dropdown-toggle::after {
    display: inline-block;
    margin-left: 0.255em;
    vertical-align: 0.255em;
    content: "";
    border-top: 0.3em solid;
    border-right: 0.3em solid transparent;
    border-bottom: 0;
    border-left: 0.3em solid transparent;
}

.nav-user{
    padding: 0 12px !important;
}

.nav-user img {
    height: 32px;
    width: 32px;
}

.rounded-circle {
    border-radius: 50% !important;
}

.dropdown-item {
    display: block;
    width: 100%;
    padding: 0.25rem 1rem;
    clear: both;
    font-weight: 400;
    color: white;
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
}

</style>
