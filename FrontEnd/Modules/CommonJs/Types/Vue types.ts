
interface PropOptions {
    type?: any;
    required?: boolean;
    default?: any;
    validator?(value: any): boolean;
}

export interface VueProps {
    [key: string]: [key: PropOptions]
}

export type VueEmit = (event: string, ...args: any[]) => void

