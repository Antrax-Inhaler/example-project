export function useClosePageAfterTimeout (emit)
{
    function closePageAfterTimeout (timeout = 1500) {
        const timer = setTimeout(() => {
            emit('close')
            clearTimeout(timer)
        }, timeout)
    }

    return { closePageAfterTimeout }
}
