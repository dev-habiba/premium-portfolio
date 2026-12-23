
<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'

const showPassword = ref(false)

const logoUrl = `${window.location.origin}/assets/images/uh-logo.png`

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const submit = () => {
    form.post(route('login.store'), {
        onFinish: () => {
            form.reset('password')
        },
    })
}
</script>

<template>
    <main class="login-wrapper">

        <!-- Decorative Background -->
        <div class="background-glow glow-one"></div>
        <div class="background-glow glow-two"></div>

        <div class="login-layout">

            <!-- LEFT BRANDING SECTION -->
            <section class="brand-section">

                <div class="brand-content">

                    <!-- Logo -->
                    <div class="brand-logo">
                        <div class="logo-symbol">
                            <img :src="logoUrl" alt="UH Logo">
                        </div>

                        <div class="logo-text">
                            <h2>Umme <span>Habiba</span></h2>
                            <p>PERSONAL PORTFOLIO</p>
                        </div>
                    </div>

                    <!-- Welcome -->
                    <div class="welcome-content">
                        <div class="welcome-tag">
                            <span class="tag-dot"></span>
                            YOUR DIGITAL WORKSPACE
                        </div>

                        <h1>
                            Welcome <span>Back!</span>
                        </h1>

                        <p>
                            Your creative world is waiting. Sign in to manage your portfolio and bring your ideas to life.
                        </p>
                    </div>

                    <!-- Features -->
                    <div class="feature-list">

                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <path d="m9 12 2 2 4-4"
                                        stroke="currentColor" stroke-width="1.7"/>
                                </svg>
                            </div>
                            <div>
                                <h4>Secure Environment</h4>
                                <p>Your data stays protected.</p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="m13 2-3 9h7l-6 11 2-9H6l7-11Z"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>
                                <h4>Fast Performance</h4>
                                <p>Manage everything effortlessly.</p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3" y="12" width="5" height="9" rx="1"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <rect x="10" y="7" width="5" height="14" rx="1"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <rect x="17" y="3" width="5" height="18" rx="1"
                                        stroke="currentColor" stroke-width="1.7"/>
                                </svg>
                            </div>
                            <div>
                                <h4>Powerful Dashboard</h4>
                                <p>Complete control in one place.</p>
                            </div>
                        </div>

                    </div>

                    <!-- Workspace Illustration -->
                    <div class="workspace-art">

                        <div class="art-window">
                            <div class="window-light"></div>
                            <div class="window-shelf"></div>
                        </div>

                        <div class="art-plant">
                            <div class="plant-leaf leaf-one"></div>
                            <div class="plant-leaf leaf-two"></div>
                            <div class="plant-leaf leaf-three"></div>
                            <div class="plant-leaf leaf-four"></div>
                            <div class="plant-stem"></div>
                            <div class="plant-pot"></div>
                        </div>

                        <div class="art-desk"></div>

                        <div class="art-laptop">
                             <div class="laptop-screen">
                                <div class="code-editor">
                                    <div class="editor-header">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <small>portfolio.vue</small>
                                    </div>

                                    <div class="code-content">
                                        <div><span class="code-purple">const</span> <span class="code-blue">developer</span> = {</div>
                                        <div class="code-indent"><span class="code-red">name:</span> <span class="code-green">'Umme Habiba'</span>,</div>
                                        <div class="code-indent"><span class="code-red">role:</span> <span class="code-green">'Full Stack Developer'</span>,</div>
                                        <div class="code-indent"><span class="code-red">skills:</span> [<span class="code-green">'Laravel'</span>, <span class="code-green">'Vue'</span>],</div>
                                        <div>};</div>
                                        <div class="code-cursor"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="laptop-base"></div>
                        </div>

                        <div class="art-coffee">
                            <div class="coffee-handle"></div>
                            <div class="coffee-cup">
                                <img :src="logoUrl" alt="UH Logo">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="brand-footer">
                    <span>© 2026 Umme Habiba | Portfolio</span>
                    <span>DESIGNED FOR CREATIVITY</span>
                </div>

            </section>


            <!-- RIGHT LOGIN SECTION -->
            <section class="form-section">

                <div class="login-card">

                    <!-- Card Logo -->
                    <div class="card-logo">
                        <span><img :src="logoUrl" alt="UH Logo"></span>
                    </div>

                    <div class="form-heading">
                        <div class="heading-label">WELCOME TO YOUR WORKSPACE</div>
                        <h2>Sign <span>In.</span></h2>
                        <p>
                            Enter your credentials to access
                            your administration dashboard.
                        </p>
                    </div>

                    <!-- Login Form -->
                    <form @submit.prevent="submit">

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">EMAIL ADDRESS</label>

                            <div class="input-wrapper"
                                :class="{ 'input-error': form.errors.email }">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3" y="5" width="18" height="14" rx="2"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <path d="m4 7 8 6 8-6"
                                        stroke="currentColor" stroke-width="1.7"/>
                                </svg>

                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    placeholder="Enter your email address"
                                    autocomplete="username"
                                    required
                                    autofocus
                                />
                            </div>

                            <small v-if="form.errors.email" class="error-message">
                                {{ form.errors.email }}
                            </small>
                        </div>


                        <!-- Password -->
                        <div class="form-group">
                            <label for="password">PASSWORD</label>

                            <div class="input-wrapper"
                                :class="{ 'input-error': form.errors.password }">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="10" width="16" height="11"
                                        rx="2" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"
                                        stroke="currentColor" stroke-width="1.7"/>
                                </svg>

                                <input
                                    id="password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                />

                                <button
                                    type="button"
                                    class="password-toggle"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                >
                                    <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"
                                            stroke="currentColor" stroke-width="1.7"/>
                                        <circle cx="12" cy="12" r="3"
                                            stroke="currentColor" stroke-width="1.7"/>
                                    </svg>

                                    <svg v-else viewBox="0 0 24 24" fill="none">
                                        <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"
                                            stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"
                                            stroke="currentColor" stroke-width="1.7"/>
                                    </svg>
                                </button>
                            </div>

                            <small v-if="form.errors.password" class="error-message">
                                {{ form.errors.password }}
                            </small>
                        </div>


                        <!-- Remember / Forgot -->
                        <div class="form-options">

                            <label class="remember-option">
                                <input
                                    v-model="form.remember"
                                    type="checkbox"
                                />
                                <span class="custom-checkbox"></span>
                                <span>Remember me</span>
                            </label>

                            <a href="#" class="forgot-link"
                                @click.prevent>
                                Forgot password?
                            </a>

                        </div>


                        <!-- General Error -->
                        <div v-if="form.errors.email && form.errors.password === undefined"
                            class="form-alert">
                            Please check your login credentials.
                        </div>


                        <!-- Submit -->
                        <button
                            type="submit"
                            class="login-button"
                            :disabled="form.processing"
                        >
                            <span v-if="!form.processing">
                                Sign In to Dashboard
                            </span>

                            <span v-else class="loading-content">
                                <span class="spinner"></span>
                                Authenticating...
                            </span>

                            <svg v-if="!form.processing" viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14m-6-6 6 6-6 6"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                    </form>

                    <!-- Secure Notice -->
                    <div class="secure-notice">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"
                                stroke="currentColor" stroke-width="1.7"/>
                            <path d="m9 12 2 2 4-4"
                                stroke="currentColor" stroke-width="1.7"/>
                        </svg>

                        <span>
                            Your connection is protected and secure.
                        </span>
                    </div>

                    <!-- <div class="card-footer">
                        © 2026 Premium Portfolio. All rights reserved.
                    </div> -->

                </div>

            </section>

        </div>

    </main>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');

:root {
    --navy: #071426;
    --navy-light: #102641;
    --gold: #d9a441;
    --gold-light: #f4cc75;
    --text-dark: #102039;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'DM Sans', sans-serif;
}

.login-wrapper {
    min-height: 100vh;
    background: #071426;
    position: relative;
    overflow: hidden;
    isolation: isolate;
}

.background-glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    pointer-events: none;
    z-index: -1;
}

.glow-one {
    width: 500px;
    height: 500px;
    background: rgba(35, 85, 137, .25);
    top: -200px;
    left: 20%;
}

.glow-two {
    width: 400px;
    height: 400px;
    background: rgba(203, 146, 46, .12);
    bottom: -200px;
    right: 10%;
}

.login-layout {
    width: min(1450px, 100%);
    min-height: 100vh;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    position: relative;
    z-index: 1;
}

/* LEFT SIDE */

.brand-section {
    position: relative;
    padding: 40px 7%;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    background:
        radial-gradient(ellipse at 80% 65%, rgba(190, 130, 40, .13), transparent 40%),
        linear-gradient(145deg, #071426, #0b1d33 65%, #071426);
}

.brand-section::before {
    content: "";
    position: absolute;
    width: 650px;
    height: 650px;
    border: 1px solid rgba(218, 166, 72, .22);
    border-radius: 50%;
    top: -350px;
    right: -320px;
    box-shadow: 0 0 0 35px rgba(218, 166, 72, .025),
                0 0 0 75px rgba(218, 166, 72, .02);
}

.brand-section::after {
    content: "";
    position: absolute;
    inset: 0;
    opacity: .18;
    pointer-events: none;
    background-image: radial-gradient(#e2b45c 1px, transparent 1px);
    background-size: 23px 23px;
    mask-image: linear-gradient(to right, black, transparent 65%);
}

.brand-content {
    position: relative;
    z-index: 2;
}

.brand-logo {
    display: flex;
    align-items: center;
    gap: 16px;
}

.logo-symbol {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 25%, #263a50, #071426 75%);
    border: 2px solid #1e2a39;
    box-shadow: 0 6px 18px rgba(173, 125, 42, .2);
    overflow: hidden;
    padding: 6px;
    flex-shrink: 0;
}

.logo-symbol img {
    width: 150%;
    height: 150%;
    display: block;
    object-fit: contain;
    border-radius: 50%;
}

.logo-text h2 {
    margin: 0;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.15;
}

.logo-text h2 span {
    color: var(--gold-light);
}

.logo-text p {
    margin: 7px 0 0;
    font-size: 9px;
    letter-spacing: 3px;
    color: #aebdd0;
}

.welcome-content {
    margin-top: 45px;
    max-width: 480px;
}

.welcome-tag {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--gold-light);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 25px;
}

.tag-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--gold);
    box-shadow: 0 0 12px var(--gold);
}

.welcome-content h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(42px, 4.5vw, 60px);
    line-height: 1.1;
    letter-spacing: -2px;
    margin: 0;
    font-weight: 700;
    white-space: nowrap;
}

.welcome-content h1 span {
    color: var(--gold-light);
}

.welcome-content > p {
    color: #b8c5d6;
    font-size: 15px;
    line-height: 1.9;
    max-width: 400px;
    margin-top: 25px;
}

.feature-list {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 25px;
    margin-top: 42px;
    flex-wrap: nowrap;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 0;
}

.feature-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    color: var(--gold-light);
    background: rgba(217, 164, 65, .09);
    border: 1px solid rgba(217, 164, 65, .22);
}

.feature-item h4 {
    margin: 0;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.feature-item p {
    margin: 4px 0 0;
    color: #899cb4;
    font-size: 9px;
    white-space: nowrap;
}

/* WORKSPACE ART */

.workspace-art {
    position: relative;
    height: 225px;
    max-width: 550px;
    margin-top: 30px;
}

.art-window {
    position: absolute;
    left: 0;
    bottom: 55px;
    width: 160px;
    height: 125px;
    border: 1px solid rgba(236, 191, 107, .3);
    background: linear-gradient(135deg, rgba(239, 174, 82, .14), transparent);
    box-shadow: inset 0 0 35px rgba(240, 177, 80, .08);
}

.window-light {
    position: absolute;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f0bd69;
    filter: blur(18px);
    top: 30px;
    left: 60px;
}

.window-shelf {
    position: absolute;
    height: 5px;
    width: 100%;
    bottom: 28px;
    background: #5c4932;
    box-shadow: 0 0 15px #b37a38;
}

.art-desk {
    position: absolute;
    width: 100%;
    height: 17px;
    bottom: 37px;
    background: linear-gradient(90deg, #725333, #d0a064, #8b6034);
    border-radius: 3px;
    box-shadow: 0 12px 25px rgba(0,0,0,.5);
}

.art-laptop {
    position: absolute;
    width: 230px;
    height: 155px;
    bottom: 51px;
    left: 35px;
    transform: perspective(500px) rotateY(-8deg);
}

.laptop-screen {
    position: absolute;
    inset: 0 8px 10px;
    border: 7px solid #27384a;
    border-bottom-width: 10px;
    border-radius: 10px 10px 3px 3px;
    background:
        radial-gradient(ellipse at 50% 80%, #273e5b, transparent 60%),
        linear-gradient(135deg, #10253f, #071426);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    box-shadow: inset 0 0 25px rgba(255, 255, 255, .04);
}

.code-editor {
    width: 100%;
    height: 100%;
    overflow: hidden;
    background: #0b1728;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
}

.editor-header {
    height: 25px;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 0 8px;
    background: #17283e;
    border-bottom: 1px solid rgba(255,255,255,.08);
}

.editor-header span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #e56b65;
}

.editor-header span:nth-child(2) {
    background: #e5b85c;
}

.editor-header span:nth-child(3) {
    background: #69bd87;
}

.editor-header small {
    margin-left: 8px;
    color: #9aacc2;
    font-size: 8px;
}

.code-content {
    padding: 12px 8px;
    color: #d7e1ef;
    font-size: 8px;
    line-height: 2;
    white-space: nowrap;
}

.code-indent {
    padding-left: 12px;
}

.code-purple { color: #c792ea; }
.code-blue { color: #82aaff; }
.code-red { color: #f07178; }
.code-green { color: #c3e88d; }

.code-cursor {
    display: inline-block;
    width: 5px;
    height: 10px;
    margin-left: 2px;
    background: var(--gold);
    vertical-align: middle;
    animation: codeBlink 1s infinite;
}

@keyframes codeBlink {
    50% { opacity: 0; }
}


.laptop-caption {
    font-size: 7px;
    letter-spacing: 3px;
    color: #a8b9cd;
}

.laptop-base {
    position: absolute;
    bottom: 0;
    left: -9px;
    right: -9px;
    height: 9px;
    background: linear-gradient(#c0c5cb, #5c6570);
    border-radius: 2px 2px 10px 10px;
}

.art-plant {
    position: absolute;
    bottom: 53px;
    right: 90px;
    width: 90px;
    height: 160px;
}

.plant-stem {
    position: absolute;
    width: 3px;
    height: 95px;
    bottom: 35px;
    left: 43px;
    background: #47704c;
}

.plant-leaf {
    position: absolute;
    width: 25px;
    height: 52px;
    background: linear-gradient(135deg, #a1ad65, #345c42);
    border-radius: 100% 0 100% 0;
    transform-origin: bottom;
}

.leaf-one {
    left: 14px;
    top: 17px;
    transform: rotate(-43deg);
}

.leaf-two {
    right: 7px;
    top: 4px;
    transform: rotate(43deg) scaleX(-1);
}

.leaf-three {
    left: 0;
    top: 65px;
    transform: rotate(-60deg);
}

.leaf-four {
    right: 0;
    top: 57px;
    transform: rotate(55deg) scaleX(-1);
}

.plant-pot {
    position: absolute;
    bottom: 0;
    left: 15px;
    width: 65px;
    height: 48px;
    background: linear-gradient(90deg, #c7c4b8, #f2e9d6, #aaa79d);
    border-radius: 4px 4px 16px 16px;
    box-shadow: 0 7px 15px rgba(0,0,0,.4);
}

.art-coffee {
    position: absolute;
    bottom: 48px;
    right: 12px;
}

.coffee-cup {
    width: 43px;
    height: 47px;
    background: linear-gradient(90deg, #101d2b, #24374b);
    border: 2px solid #b78a42;
    border-radius: 5px 5px 12px 12px;
    display: grid;
    place-items: center;
    color: var(--gold-light);
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 800;
}

.coffee-cup img {
    width: 65%;
    height: 65%;
    object-fit: contain;
}

.coffee-handle {
    position: absolute;
    right: -12px;
    top: 9px;
    width: 16px;
    height: 24px;
    border: 3px solid #b78a42;
    border-left: 0;
    border-radius: 0 10px 10px 0;
}

.brand-footer {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    color: #73869f;
    font-size: 9px;
    letter-spacing: 1px;
}

/* RIGHT SIDE */

.form-section {
    display: grid;
    place-items: center;
    padding: 45px 8%;
    background:
        radial-gradient(circle at 100% 0%, rgba(218, 166, 72, .08), transparent 40%),
        #0d2038;
}

.login-card {
    width: 100%;
    max-width: 470px;
    padding: 30px 45px 30px;
    background: linear-gradient(145deg, #ffffff, #f5f7fc);
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 23px;
    box-shadow: 0 30px 90px rgba(0,0,0,.28),
                0 2px 8px rgba(255,255,255,.2);
}

.card-top {
    display: flex;
    justify-content: flex-end;
}

.admin-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #8a5b15;
    background: #fff3d9;
    border: 1px solid #f4e2bb;
    border-radius: 30px;
    padding: 9px 14px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.lock-icon svg {
    width: 15px;
    height: 15px;
}

.card-logo {
    width: 75px;
    height: 75px;
    margin: 12px auto 20px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: radial-gradient(circle at 35% 25%, #263a50, #071426 75%);
    border: 3px solid var(--gold);
    box-shadow: 0 6px 18px rgba(173, 125, 42, .2);
    overflow: hidden;
    padding: 8px;
}

.card-logo span {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-logo img {
    width: 150%;
    height: 150%;
    display: block;
    object-fit: contain;
}

.form-heading {
    text-align: center;
    margin-bottom: 32px;
}

.heading-label {
    color: #a67b37;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.form-heading h2 {
    margin: 0;
    font-family: 'Playfair Display', serif;
    color: #102039;
    font-size: 39px;
    letter-spacing: -1px;
}

.form-heading h2 span {
    color: #bd862e;
}

.form-heading p {
    margin: 10px 0 0;
    color: #8290a3;
    font-size: 12px;
    line-height: 1.7;
}

.form-group {
    margin-bottom: 23px;
}

.form-group label {
    display: block;
    margin-bottom: 10px;
    color: #44536a;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.input-wrapper {
    height: 55px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 16px;
    background: #f9fafc;
    border: 1px solid #dce2eb;
    border-radius: 10px;
    transition: .25s ease;
}

.input-wrapper:focus-within {
    border-color: #c4974a;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(217,164,65,.1);
}

.input-wrapper.input-error {
    border-color: #d9534f;
}

.input-wrapper > svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
    color: #8290a3;
}

.input-wrapper input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: none;
    background: transparent;
    color: #102039;
    font-family: inherit;
    font-size: 12px;
}

.input-wrapper input::placeholder {
    color: #a1adbd;
}

.password-toggle {
    padding: 5px;
    border: 0;
    background: transparent;
    cursor: pointer;
    color: #8290a3;
    display: grid;
    place-items: center;
}

.password-toggle svg {
    width: 19px;
    height: 19px;
}

.password-toggle:hover {
    color: #a9782b;
}

.error-message {
    display: block;
    margin-top: 7px;
    color: #d9534f;
    font-size: 11px;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 3px 0 25px;
}

.remember-option {
    display: flex;
    align-items: center;
    gap: 9px;
    cursor: pointer;
    color: #65748a;
    font-size: 11px;
}

.remember-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.custom-checkbox {
    width: 16px;
    height: 16px;
    border: 1px solid #cbd3df;
    border-radius: 4px;
    background: #fff;
    position: relative;
}

.remember-option input:checked + .custom-checkbox {
    background: #b98432;
    border-color: #b98432;
}

.remember-option input:checked + .custom-checkbox::after {
    content: "";
    position: absolute;
    left: 4px;
    top: 1px;
    width: 5px;
    height: 9px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.forgot-link {
    color: #a9782b;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
}

.forgot-link:hover {
    color: #714812;
    text-decoration: underline;
}

.form-alert {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 7px;
    background: #fff0f0;
    color: #bd3434;
    font-size: 11px;
}

.login-button {
    width: 100%;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    color: #fff;
    border: 0;
    border-radius: 10px;
    background: linear-gradient(110deg, #f1c46c, #c48b32 55%, #94601c);
    box-shadow: 0 8px 18px rgba(180, 126, 43, .2);
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .25s ease;
}

.login-button svg {
    width: 19px;
    height: 19px;
}

.login-button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(180, 126, 43, .32);
    filter: brightness(1.05);
}

.login-button:disabled {
    opacity: .7;
    cursor: not-allowed;
}

.loading-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.spinner {
    width: 15px;
    height: 15px;
    border: 2px solid rgba(255,255,255,.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin .7s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.secure-notice {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 27px;
    color: #8997a9;
    font-size: 10px;
}

.secure-notice svg {
    width: 16px;
    height: 16px;
    color: #a77a36;
}

.card-footer {
    border-top: 1px solid #e9edf3;
    margin-top: 25px;
    padding-top: 20px;
    text-align: center;
    color: #9aa5b3;
    font-size: 9px;
}

/* RESPONSIVE */

@media (max-width: 1000px) {
    .brand-section {
        padding: 45px 6%;
    }

    .form-section {
        padding: 35px 5%;
    }

    .login-card {
        padding: 35px 28px 25px;
    }

    .workspace-art {
        transform: scale(.85);
        transform-origin: left bottom;
    }
}

@media (max-width: 760px) {
    .login-layout {
        grid-template-columns: 1fr;
    }

    .brand-section {
        min-height: auto;
        padding: 35px 25px 20px;
    }

    .welcome-content {
        margin-top: 40px;
    }

    .welcome-content h1 {
        font-size: 57px;
    }

    .welcome-content > p {
        font-size: 13px;
    }

     .feature-list {
        flex-wrap: wrap;
        gap: 12px;
    }

    .feature-item {
        flex: 1 1 45%;
    }

    .workspace-art {
        display: none;
    }

    .brand-footer {
        margin-top: 35px;
    }

    .form-section {
        padding: 35px 18px 45px;
    }

    .login-card {
        max-width: 470px;
        padding: 30px 25px 24px;
    }
}

@media (max-width: 400px) {
    .welcome-content h1 {
        font-size: 48px;
    }

    .brand-logo {
        gap: 8px;
    }

    .logo-symbol {
        width: 50px;
        font-size: 45px;
    }

    .logo-text h2 {
        font-size: 19px;
    }

    .login-card {
        padding: 25px 18px 22px;
    }

    .form-options {
        align-items: flex-start;
    }
}

@media screen and (max-width: 768px) {

    /* Hide Branding Section */
    .brand-section {
        display: none !important;
    }

    /* Hide Decorative Background */
    .background-glow {
        display: none !important;
    }

    /* Main Login Wrapper */
    .login-wrapper {
        width: 100%;
        min-height: 100vh;
        padding: 0;
        margin: 0;
    }

    /* Login Layout */
    .login-layout {
        display: block;
        width: 100%;
        min-height: 100vh;
        padding: 0;
        margin: 0;
    }

    /* Show Only Login Form */
    .form-section {
        display: flex !important;
        width: 100%;
        min-height: 100vh;
        padding: 25px 18px;
        margin: 0;
        justify-content: center;
        align-items: center;
        box-sizing: border-box;
    }

    /* Login Card */
    .login-card {
        width: 100%;
        max-width: 430px;
        margin: 0 auto;
        box-sizing: border-box;
    }
}

@media screen and (max-width: 480px) {

    .form-section {
        padding: 20px 15px;
    }

    .login-card {
        padding: 25px 20px;
        border-radius: 18px;
    }

    .form-heading h2 {
        font-size: 34px;
    }
}

</style>
