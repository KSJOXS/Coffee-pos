export function formatCurrency(amount) {
    return new Intl.NumberFormat('lo-LA', {
        style: 'currency',
        currency: 'LAK',
        minimumFractionDigits: 0
    }).format(amount)
}

export function formatDate(date) {
    return new Date(date).toLocaleDateString('lo-LA')
}

export function formatTime(date) {
    return new Date(date).toLocaleTimeString('lo-LA', {
        hour: '2-digit',
        minute: '2-digit'
    })
}