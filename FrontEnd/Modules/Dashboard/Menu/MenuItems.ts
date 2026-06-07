import { IMenuItem } from '#CommonJs/Contracts/IMenuItem'
import users from '#Modules/Users/MenuAdmin/UsersAdminMenu'
import dashboardHome from './DashboardHome'

const menus: IMenuItem[] = [
     dashboardHome,
     users,
]

export default menus

