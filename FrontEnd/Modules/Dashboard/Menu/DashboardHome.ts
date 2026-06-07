import { defineAsyncComponent } from 'vue'
import { IMenuItem } from '#CommonJs/Contracts/IMenuItem'

const menu: IMenuItem = {
  name: 'Admin Dashboard',
  path: '/admin',
  component: () => import('../Views/DashboardHome.vue'),
  icon: defineAsyncComponent(() => import('#Icons/regular/home.svg')),

  subMenuTitle: 'Dashboard Home',
}

export default menu
