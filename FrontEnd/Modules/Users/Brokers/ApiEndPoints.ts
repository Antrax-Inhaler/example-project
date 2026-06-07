//Users
export const API_ADMIN_USERS = 'admin/users'
export const API_ADMIN_GET_CURRENT_USER = 'admin/users/current'
export const API_ADMIN_GET_USER_BY_EMAIL = 'admin/users/by-email/{email}'
export const API_ADMIN_USERS_WITH_BILLING = 'admin/users/{userId}/withBilling'
export const API_ADMIN_UPDATE_USER = 'admin/users/'
export const API_ADMIN_DELETE_USER = 'admin/users/'
export const API_ADMIN_CREATE_USER = 'admin/users'
export const API_ADMIN_GET_USERS_SEARCH = 'admin/users/search/{keywords}' //for search user

//Users - Non-Admin
export const API_USERS_UPDATE_USER = 'user/profile/'

export const API_USERS_UPDATE_PROFILE = 'user/profile'

//Roles
export const API_ADMIN_ROLES = 'admin/roles'
export const API_ADMIN_ROLE = 'admin/roles/{id}'
export const API_ADMIN_UPDATE_ROLE = 'admin/roles/{id}'
export const API_ADMIN_DELETE_ROLE = 'admin/roles/{id}'
export const API_ADMIN_GET_ROLES_SEARCH = 'admin/roles/search/{keywords}' //for search user

//Subscriptions
export const API_ADMIN_SUBSCRIPTIONS = 'admin/subscriptions'
export const API_ADMIN_SUBSCRIPTION = 'admin/subscriptions/{id}'
export const API_ADMIN_GET_SUBSCRIPTIONS_SEARCH = 'admin/subscriptions/search/{keywords}'
export const USER_NOTES_URL = (userId: number): string => `admin/users/${userId}/notes`