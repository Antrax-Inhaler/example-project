/*
* Generates unique ID for each Vue component based on the component path
* */
export default function vueUUID () {
    return {
        name: 'vue:uuid',

        transform (code, id) {
            if (id.slice(-4) !== '.vue') return null

            return code.includes('<script setup')
                    ? transformSetupComponent(code, id)
                    : transformScriptComponent(code, id)
        }
    }
}


function transformScriptComponent (code, id)
{
    if (code.includes('useAsyncData(')) {
        const uuid = String(hashCode(id))
        code = code.replace('defineComponent({', `defineComponent({ uuid: ${uuid}, `)
    }
    // uncomment if ever needed
    // else if (code.includes('uuid: true')) {
    //     const uuid = String(hashCode(id))
    //     code = code.replace('uuid: true,', `uuid: ${uuid}, `)
    // }

    return code
}

function transformSetupComponent (code, id)
{
    // uncomment if ever needed
    if (code.includes('useAsyncData(')/* || code.includes('<script setup uuid')*/) {
        const uuid = String(hashCode(id))
        code = `
                <script>
                    export default {
                        uuid: ${uuid},
                    }</script>
                ` + code
    }

    return code
}


function hashCode (value)
{
    let hash = 0
    if (value.length === 0) return hash

    for (let i = 0; i < value.length; i++) {
        const char = value.charCodeAt(i)
        hash = (hash << 5) - hash + char
        hash |= 0
    }

    return Math.abs(hash)
}
