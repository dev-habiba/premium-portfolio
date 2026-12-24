<script setup>
    import { router } from '@inertiajs/vue3'

    const deshbord_route = () => {
        router.get(route('dashboard'))
    }

    //*************** Dynamic Sidebar Menu list ***********/
    const sidebarStructure = [
        // Dashboard Section
        {
            name: 'Dash',
            type: 'title',
        },
        {
            name: 'Dashboard', // Menu Name
            icon: 'fa-solid fa-gauge-simple-high align-middle', // Menu Icon
            route: 'dashboard', // Route Name
            // badge: { text: '5', class: 'badge bg-success rounded-pill' } // Menu badge 
        },

        // Portfolio Section
        {
            name: 'PORTFOLIO',
            type: 'title',
        },
        {
            name: 'Projects Manage', // Menu Name
            icon: 'fa-solid fa-diagram-project align-middle', // Menu Icon
            route: 'projects.index', // Route Name
        },
        {
            name: 'Skills Manage', // Menu Name
            icon: 'fa-solid fa-code align-middle', // Menu Icon
            route: 'skills.index', // Route Name
        },
        {
            name: 'Project Category', // Menu Name
            icon: 'fa-solid fa-layer-group align-middle', // Menu Icon
            route: 'project_categories.index', // Route Name
        },
        {
            name: 'Experiences', // Menu Name
            icon: 'fa-solid fa-briefcase align-middle', // Menu Icon
            route: 'experiences.index', // Route Name
        },
        {
            name: 'Educations', // Menu Name
            icon: 'fa-solid fa-graduation-cap align-middle', // Menu Icon
            route: 'educations.index', // Route Name
        },
        {
            name: 'Services', // Menu Name
            icon: 'fa-solid fa-briefcase align-middle', // Menu Icon
            route: 'services.index', // Route Name
        },
        {
            name: 'Testimonials', // Menu Name
            icon: 'fa-solid fa-comments align-middle', // Menu Icon
            route: 'testimonials.index', // Route Name
        },
        {
            name: 'Achievements', // Menu Name
            icon: 'fa-solid fa-award align-middle', // Menu Icon
            route: 'achievements.index', // Route Name
        },
        




        // Frontend Section
        {
            name: 'FRONTEND',
            type: 'title',
        },
        {
            name: 'Pages Manage', // Menu Name
            icon: 'fa-solid fa-file-lines align-middle', // Menu Icon
            route: 'pages.index', // Route Name
        },
        {
            name: 'Blog Categories', // Menu Name
            icon: 'fa-solid fa-folder-open align-middle', // Menu Icon
            route: 'blog_categories.index', // Route Name
        },
        {
            name: 'Tags Manage', // Menu Name
            icon: 'fa-solid fa-tags align-middle', // Menu Icon
            route: 'tags.index', // Route Name
        },
        {
            name: 'Blog Posts Manage', // Menu Name
            icon: 'fa-solid fa-newspaper align-middle', // Menu Icon
            route: 'blog_posts.index', // Route Name
        },




        // Settings Section
        {
            name: 'Settings', // Menu Name
            icon: 'fa-solid fa-gear align-middle', // Menu Icon
            id: 'sidebarSettingsLevel', // Main collapse id
            children: [
                { name: 'Media Category', route: 'media_category.index' }, // Sub menu name and route Name
                { name: 'Media Manage', route: 'media.index' }, // Sub menu name and route Name
                // { name: 'User Manage', route: 'users.index' }, // Sub menu name and route Name
                { name: 'Settings Manage', route: 'settings.index' }, // Sub menu name and route Name
            ]
        },
    ]

    // পেজ পরিবর্তন করার কমন ফাংশন
    const navigateTo = (routeName) => {
        router.get(route(routeName))
    }

    // কোনো মেইন মেনু (Parent) অ্যাক্টিভ আছে কিনা তা চেক করার ফাংশন
    const isParentActive = (item) => {
        if (!item.children) {
            return route().current(item.route)
        }
        return item.children.some(child => route().current(child.route))
    }
</script>


<template>
    <!-- Sidenav Menu Start -->
    <div class="sidenav-menu">

        <!-- Brand Logo -->
        <a href="" @click.prevent="deshbord_route" class="logo">
            <span class="logo-light">
                <span class="logo-lg">
                    <!-- <img :src="logoLg" alt="logo"> -->
                    <img :src="'/assets/images/logo.png'" alt="logo">
                </span>
                <span class="logo-sm">
                    <img :src="'/assets/images/logo-sm.png'" alt="small logo">
                </span>
            </span>

            <span class="logo-dark">
                <span class="logo-lg">
                    <img :src="'/assets/images/logo-dark.png'" alt="dark logo">
                </span>
                <span class="logo-sm">
                    <img :src="'/assets/images/logo-sm.png'" alt="small logo">
                </span>
            </span>
        </a>

        <!-- Sidebar Hover Menu Toggle Button -->
        <button class="button-sm-hover">
            <i class="fa-regular fa-circle-dot align-middle"></i>
        </button>

        <!-- Full Sidebar Menu Close Button -->
        <button class="button-close-fullsidebar">
            <i class="fa-solid fa-x align-middle"></i>
        </button>

        <!-- আপনার অরিজিনাল স্ক্রোলবার কন্টেইনার -->
        <div data-simplebar>

            <!--- Sidenav Menu -->
            <ul class="side-nav">

                <!-- Dynamic Sidebar Menu -->
                <template v-for="(item, index) in sidebarStructure" :key="index">

                    <!-- Section Title -->
                    <li v-if="item.type === 'title'" class="side-nav-title">
                        {{ item.name }}
                    </li>

                    <!-- Normal Menu -->
                    <li v-else class="side-nav-item" :class="{ 'active': isParentActive(item) }">

                        <!-- Menu Without Submenu -->
                        <a v-if="!item.children" href="#" @click.prevent="navigateTo(item.route)" class="side-nav-link" :class="{ 'active': route().current(item.route) }">
                            <span class="menu-icon">
                                <i :class="item.icon"></i>
                            </span>

                            <span class="menu-text">
                                {{ item.name }}
                            </span>

                            <span v-if="item.badge" :class="item.badge.class">
                                {{ item.badge.text }}
                            </span>
                        </a>

                        <!-- Menu With Submenu -->
                        <template v-else>

                            <a data-bs-toggle="collapse"
                                :href="'#' + item.id"
                                :aria-expanded="isParentActive(item) ? 'true' : 'false'"
                                :aria-controls="item.id"
                                class="side-nav-link"
                                :class="{ 'active': isParentActive(item) }"
                            >
                                <span class="menu-icon">
                                    <i :class="item.icon"></i>
                                </span>

                                <span class="menu-text">
                                    {{ item.name }}
                                </span>

                                <i class="fa-solid fa-chevron-down ms-auto fs-10"></i>
                            </a>

                            <!-- Submenu Collapse Area -->
                            <div class="collapse" :class="{ 'show': isParentActive(item) }" :id="item.id">
                                <ul class="sub-menu">

                                    <li v-for="(child, childIndex) in item.children" :key="childIndex" class="side-nav-item">
                                        <a href="#"
                                            @click.prevent="navigateTo(child.route)"
                                            class="side-nav-link"
                                            :class="{ 'active': route().current(child.route) }"
                                        >
                                            <span class="menu-text">
                                                {{ child.name }}
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </template>
                    </li>
                </template>
            </ul>
        </div>
    </div>
</template>