import { Component, ComputedOptions, MethodOptions } from 'vue'

export interface IMenuItem {
    name: string,
    path: string,
    menuPath?: string,
    component: () => any,
    icon: Component<any, any, any, ComputedOptions, MethodOptions>, //defineAsyncComponent

    subMenuTitle?: string,

    // submenu and children are different. Submenu is on the main level, e.g. users  and users/roles are both main views
    // children - see the router 4 docs
    subMenu?: IMenuItem[],
    children?: IMenuItem[],
}
