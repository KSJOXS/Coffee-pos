<template>
    <div class="auth-wrapper">
        <header class="auth-header">
            <div class="logo-box">
                <span class="coffee-icon">☕</span>
                <div class="brand-info">
                    <h1 class="brand-name">COFFEE CENTER</h1>
                    <p class="brand-tagline">ລະບົບຈັດການຮ້ານກາເຟຄົບວົງຈອນ</p>
                </div>
            </div>
        </header>

        <main class="auth-content">
            <div class="slot-container">
                <slot></slot>
            </div>
        </main>

        <footer class="auth-footer">
            <p>© 2026 Coffee Shop POS. ສະຫງວນລິຂະສິດ.</p>
        </footer>
    </div>
</template>

<style scoped>
.auth-wrapper {
    min-height: 100vh;
    width: 100%;
    display: flex;
    flex-direction: column;
    background-color: #0f172a;
    background-image: radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
    background-size: 32px 32px;
}

.auth-header {
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    flex-shrink: 0;
}

.brand-name {
    color: #ffffff;
    font-size: 28px;
    font-weight: 800;
    margin: 0;
}

.auth-content {
    flex-grow: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.slot-container {
    width: 100%;
    max-width: 420px;
    /* 🚀 ໃຊ້ fade ທຳມະດາເພື່ອບໍ່ໃຫ້ UI ເບີຈາກການຂຍັບ (Transform) */
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.auth-footer {
    padding: 30px;
    text-align: center;
    color: rgba(255, 255, 255, 0.4);
    font-size: 12px;
}
</style>