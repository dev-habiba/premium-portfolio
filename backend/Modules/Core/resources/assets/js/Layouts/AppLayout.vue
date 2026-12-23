<script setup>
    import Sidebar from '../Components/Sidebar.vue'
    import Topbar from '../Components/Topbar.vue'
    import Footer from '../Components/Footer.vue'
    import ThemeSettings from '../Components/ThemeSettings.vue'
</script>


<template>
    <div class="wrapper">

        <!-- Sidebar -->
        <Sidebar />

        <!-- Topbar -->
        <Topbar />

        <!-- Page Content -->
        <div class="page-content">
            <div class="page-container">

                <!-- Inertia Page Inject Here -->
                <slot />

            </div>

            <!-- Footer -->
            <Footer />
        </div>

        <!-- Theme Settings -->
        <ThemeSettings />

    </div>
</template>
