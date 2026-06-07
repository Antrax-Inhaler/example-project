import { defineAsyncComponent } from 'vue'
import { IMenuItem } from '#CommonJs/Contracts/IMenuItem'

const menu: IMenuItem = {
    name: 'User Management',
    path: '/admin/users',
    component: () => import('#Modules/Users/Views/UsersAdmin.vue'),
    icon: defineAsyncComponent(() => import('#Icons/regular/users.svg')),

    subMenuTitle: 'Users',

    subMenu: [
        {
            name: 'Users',
            path: '/admin/users',
            component: () => import('#Modules/Users/Views/UsersAdmin.vue'),
            icon: defineAsyncComponent(() => import('#Icons/regular/home.svg')),
        },
        {
            name: 'Roles',
            path: '/admin/users/roles',
            component: () => import('#Modules/Users/Views/RolesAdmin.vue'),
            icon: defineAsyncComponent(() => import('#Icons/regular/role.svg'))
        },
        {
            name: 'Auth',
            path: '/admin/users/auth',
            component: () => import('#Modules/Auth/Views/AuthAdmin.vue'),
            icon: defineAsyncComponent(() => import('#Icons/regular/key-regular.svg'))
        },
        {
            name: 'Subscriptions',
            path: '/admin/users/subscription',
            component: () => import('#Modules/Users/Views/SubscriptionAdmin.vue'),
            icon: defineAsyncComponent(() => import('#Icons/regular/key-regular.svg'))
        },
    ]
}

export default menu
