import { defineAsyncComponent } from 'vue'
import { IMenuItem } from '#CommonJs/Contracts/IMenuItem'
import AdminMenuItems from '#Modules/Dashboard/Menu/MenuItems'
import PublicMenuItems from '#Pages/Menu/MenuItems'

export default [

    ...PublicMenuItems,
    ...generateRoutesFromMenu(AdminMenuItems), // /admin/{route}

    // Add the profile route HERE (before catch-all routes)
    {
        path: '/my-profile',
        name: 'MyProfile',
        component: () => import('#Modules/Users/Views/UserProfile.vue'),
        meta: { requiresAuth: true }
    },

    {
        path: '/admin/:catchAll(.*)',
        redirect: '/admin',
    },

    {
        path: '/unauthorized',
        name: 'unauthorized',
        component: () => import('../Pages/Unauthorized.vue'),
    },

    {
        path: '/404',
        name: '404',
        component: () => import('../Pages/404.vue'),
    },

    {
        path: '/:catchAll(.+)',
        component: () => import('../Pages/404.vue'),
    },
]

function generateRoutesFromMenu (menu: Array<any> = [], routes: IMenuItem[] = [])
{
    for (const item of menu) {
        const newItem = { ...item }
        delete newItem.subMenu //submenu not needed, it will be flatten
        routes.push(newItem)

        if (item.subMenu?.length) {
            generateRoutesFromMenu(item.subMenu, routes)
        }
    }

    return routes
}