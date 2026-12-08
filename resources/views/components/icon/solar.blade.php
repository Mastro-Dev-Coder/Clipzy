@props(['name', 'class' => 'h-5 w-5'])

@switch($name)
    @case('home')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M4 10.5L10.94 5.06C11.55 4.58 12.45 4.58 13.06 5.06L20 10.5V18C20 19.1 19.1 20 18 20H6C4.9 20 4 19.1 4 18V10.5Z"
                class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M9.5 20V14.5C9.5 13.67 10.17 13 11 13H13C13.83 13 14.5 13.67 14.5 14.5V20" class="stroke-current"
                stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('users')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M16.5 7.5C16.5 9.16 15.16 10.5 13.5 10.5C11.84 10.5 10.5 9.16 10.5 7.5C10.5 5.84 11.84 4.5 13.5 4.5C15.16 4.5 16.5 5.84 16.5 7.5Z"
                class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M6.5 9C7.88 9 9 7.88 9 6.5C9 5.12 7.88 4 6.5 4C5.12 4 4 5.12 4 6.5C4 7.88 5.12 9 6.5 9Z"
                class="stroke-current opacity-30" stroke-width="1.5" />
            <path
                d="M13.5 12.5C10.74 12.5 8.5 14.74 8.5 17.5V18.5C8.5 19.33 9.17 20 10 20H17C17.83 20 18.5 19.33 18.5 18.5V17.5C18.5 14.74 16.26 12.5 13.5 12.5Z"
                class="stroke-current" stroke-width="1.5" />
            <path d="M4 19V17.75C4 15.96 5.46 14.5 7.25 14.5C7.99 14.5 8.67 14.75 9.22 15.18" class="stroke-current"
                stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('compass')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M14.82 9.18L13.29 14.29L8.18 15.82L9.71 10.71L14.82 9.18Z" class="stroke-current" stroke-width="1.5"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('play')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }}
            aria-hidden="true">
            <path
                d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                stroke="currentColor" stroke-width="1.5" />
        </svg>
    @break

    @case('play-solid')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M9 7.75V16.25L16 12L9 7.75Z" fill="currentColor" />
        </svg>
    @break

    @case('pause')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }}
            aria-hidden="true">
            <path
                d="M2 6C2 4.11438 2 3.17157 2.58579 2.58579C3.17157 2 4.11438 2 6 2C7.88562 2 8.82843 2 9.41421 2.58579C10 3.17157 10 4.11438 10 6V18C10 19.8856 10 20.8284 9.41421 21.4142C8.82843 22 7.88562 22 6 22C4.11438 22 3.17157 22 2.58579 21.4142C2 20.8284 2 19.8856 2 18V6Z"
                stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5"
                d="M14 6C14 4.11438 14 3.17157 14.5858 2.58579C15.1716 2 16.1144 2 18 2C19.8856 2 20.8284 2 21.4142 2.58579C22 3.17157 22 4.11438 22 6V18C22 19.8856 22 20.8284 21.4142 21.4142C20.8284 22 19.8856 22 18 22C16.1144 22 15.1716 22 14.5858 21.4142C14 20.8284 14 19.8856 14 18V6Z"
                stroke="currentColor" stroke-width="1.5" />
        </svg>
    @break

    @case('upload')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M12 15.5V6.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
            <path d="M8.5 10L12 6.5L15.5 10" class="stroke-current" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M5 15.5V17C5 18.66 6.34 20 8 20H16C17.66 20 19 18.66 19 17V15.5" class="stroke-current opacity-30"
                stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('wallet')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M5 8C5 6.34 6.34 5 8 5H17C18.66 5 20 6.34 20 8V16C20 17.66 18.66 19 17 19H8C6.34 19 5 17.66 5 16V8Z"
                class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M16 12H20" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
            <path d="M4 9.5V8C4 6.34 5.34 5 7 5H16" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
            <circle cx="16.5" cy="12" r="1" fill="currentColor" />
        </svg>
    @break

    @case('shield')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M12 3.75L18.25 6.08V10.97C18.25 15.08 15.59 18.86 12 20.25C8.41 18.86 5.75 15.08 5.75 10.97V6.08L12 3.75Z"
                class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M9.75 12L11.25 13.5L14.75 10" class="stroke-current" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('search')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="11" cy="11" r="5.75" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M15.5 15.5L19 19" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('sparkles')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M12 3.75L13.88 8.12L18.25 10L13.88 11.88L12 16.25L10.12 11.88L5.75 10L10.12 8.12L12 3.75Z"
                class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M18.5 4.5L19 5.67L20.17 6.17L19 6.67L18.5 7.83L18 6.67L16.83 6.17L18 5.67L18.5 4.5Z"
                class="stroke-current" stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('user')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="8" r="3.25" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M6.5 19C6.5 15.96 8.96 13.5 12 13.5C15.04 13.5 17.5 15.96 17.5 19" class="stroke-current"
                stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('login')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M10 7.5V6.75C10 5.51 11.01 4.5 12.25 4.5H16.25C17.49 4.5 18.5 5.51 18.5 6.75V17.25C18.5 18.49 17.49 19.5 16.25 19.5H12.25C11.01 19.5 10 18.49 10 17.25V16.5"
                class="stroke-current opacity-30" stroke-width="1.5" stroke-linecap="round" />
            <path d="M14 12H5.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
            <path d="M8.5 9L5.5 12L8.5 15" class="stroke-current" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('vertical')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="7.25" y="3.75" width="9.5" height="16.5" rx="2.75" class="stroke-current opacity-30"
                stroke-width="1.5" />
            <path d="M10 17.25H14" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('horizontal')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="3.75" y="7.25" width="16.5" height="9.5" rx="2.75" class="stroke-current opacity-30"
                stroke-width="1.5" />
            <path d="M17.25 10V14" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('volume-loud')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M12.1402 4.90978C11.426 5.25674 10.5209 5.85164 9.2311 6.70205L9.01216 6.84641C8.9955 6.8574 8.97905 6.86824 8.96283 6.87895C8.58263 7.12974 8.31931 7.30343 8.03077 7.43078C7.74641 7.55627 7.44756 7.64593 7.14108 7.69768C6.83009 7.7502 6.51464 7.75013 6.05918 7.75004C6.03974 7.75004 6.02004 7.75003 6.00008 7.75003C4.55641 7.75003 4.06911 7.76631 3.6548 7.958C3.25445 8.14323 2.82804 8.54443 2.6188 8.93278C2.40052 9.33789 2.36045 9.75309 2.2834 11.0173C2.26225 11.3642 2.25 11.6968 2.25 12C2.25 12.3033 2.26225 12.6358 2.2834 12.9828C2.36045 14.247 2.40052 14.6622 2.6188 15.0673C2.82804 15.4556 3.25445 15.8568 3.6548 16.0421C4.06911 16.2338 4.55641 16.25 6.00008 16.25C6.02004 16.25 6.03973 16.25 6.05917 16.25C6.51464 16.2499 6.83009 16.2499 7.14108 16.3024C7.44756 16.3541 7.74641 16.4438 8.03077 16.5693C8.31931 16.6966 8.58263 16.8703 8.96282 17.1211C8.97905 17.1318 8.99549 17.1427 9.01216 17.1537L9.2311 17.298C10.5209 18.1484 11.426 18.7433 12.1402 19.0903C12.8525 19.4363 13.2087 19.4502 13.4578 19.3651C13.5952 19.3183 13.7297 19.2498 13.8485 19.1664C14.0651 19.0141 14.2626 18.7195 14.4015 17.9482C14.541 17.1733 14.5924 16.1014 14.6635 14.5706C14.7156 13.451 14.75 12.5118 14.75 12C14.75 11.4883 14.7156 10.549 14.6635 9.42946C14.5924 7.89871 14.541 6.82677 14.4015 6.05188C14.2626 5.28052 14.0651 4.98595 13.8485 4.8337C13.7297 4.75023 13.5952 4.68181 13.4578 4.63492C13.2087 4.54989 12.8525 4.56376 12.1402 4.90978ZM11.4848 3.56055C12.3108 3.15928 13.1241 2.9361 13.9423 3.21531C14.2142 3.30809 14.4759 3.44128 14.7109 3.60646C15.417 4.10266 15.7159 4.88667 15.8778 5.78612C16.037 6.67048 16.0914 7.84243 16.1592 9.30232L16.1619 9.35983C16.2137 10.4748 16.25 11.448 16.25 12C16.25 12.552 16.2137 13.5253 16.1619 14.6402L16.1592 14.6977C16.0914 16.1576 16.037 17.3296 15.8778 18.2139C15.7159 19.1134 15.417 19.8974 14.7109 20.3936C14.4759 20.5588 14.2142 20.692 13.9423 20.7848C13.1241 21.064 12.3108 20.8408 11.4848 20.4395C10.6712 20.0443 9.68413 19.3934 8.45327 18.5819L8.18647 18.4059C7.73856 18.1106 7.58448 18.0119 7.42513 17.9416C7.25452 17.8663 7.0752 17.8125 6.89132 17.7814C6.71956 17.7524 6.5366 17.75 6.00008 17.75C5.94569 17.75 5.89203 17.7501 5.83907 17.7501C4.62215 17.7507 3.77659 17.7512 3.02496 17.4034C2.33016 17.082 1.66141 16.4527 1.29828 15.7788C0.905663 15.0501 0.859593 14.2881 0.794087 13.2045C0.791489 13.1615 0.788861 13.1181 0.786179 13.0741C0.763733 12.7058 0.75 12.3416 0.75 12C0.75 11.6585 0.763733 11.2943 0.786179 10.926C0.788861 10.882 0.791489 10.8385 0.794087 10.7955C0.859593 9.712 0.905663 8.94996 1.29828 8.22128C1.66141 7.54732 2.33016 6.9181 3.02496 6.59664C3.77659 6.24889 4.62215 6.24933 5.83906 6.24998C5.89203 6.25 5.94569 6.25003 6.00008 6.25003C6.5366 6.25003 6.71956 6.24762 6.89132 6.21862C7.0752 6.18757 7.25452 6.13377 7.42513 6.05848C7.58448 5.98815 7.73856 5.88945 8.18647 5.59411L8.45328 5.4182C9.68414 4.60662 10.6712 3.95576 11.4848 3.56055ZM19.5199 5.42408C19.8381 5.1589 20.311 5.2019 20.5762 5.52011L20 6.00024C20.5762 5.52011 20.5762 5.52011 20.5762 5.52011L20.5773 5.52148L20.5786 5.52303L20.5816 5.52664L20.5891 5.53591C20.5948 5.543 20.6018 5.55194 20.6102 5.56272C20.6269 5.5843 20.6486 5.6133 20.6748 5.64986C20.727 5.723 20.7966 5.8264 20.8775 5.96125C21.0394 6.23106 21.2462 6.62623 21.45 7.15601C21.8582 8.21738 22.25 9.80868 22.25 12.0002C22.25 14.1918 21.8582 15.7831 21.45 16.8445C21.2462 17.3743 21.0394 17.7694 20.8775 18.0392C20.7966 18.1741 20.727 18.2775 20.6748 18.3506C20.6486 18.3872 20.6269 18.4162 20.6102 18.4378C20.6052 18.4442 20.6007 18.45 20.5966 18.4551C20.5939 18.4586 20.5914 18.4617 20.5891 18.4646L20.5816 18.4739L20.5786 18.4775L20.5773 18.479C20.5773 18.479 20.5762 18.4804 20 18.0002L20.5762 18.4804C20.311 18.7986 19.8381 18.8416 19.5199 18.5764C19.2032 18.3125 19.1591 17.8429 19.42 17.5247M19.42 17.5247C19.42 17.5247 19.4218 17.5224 19.4235 17.5202C19.4288 17.5134 19.4393 17.4996 19.4542 17.4788C19.4839 17.4371 19.5315 17.367 19.5913 17.2675C19.7106 17.0686 19.8788 16.7512 20.05 16.306C20.3918 15.4174 20.75 14.0087 20.75 12.0002C20.75 9.99181 20.3918 8.58311 20.05 7.69448C19.8788 7.24926 19.7106 6.93192 19.5913 6.73299C19.5315 6.63347 19.4839 6.56343 19.4542 6.52172C19.4393 6.50086 19.4288 6.48709 19.4235 6.48024C19.4218 6.47803 19.42 6.47578 19.42 6.47578L19.4235 6.48024L19.422 6.47812L19.42 6.47578C19.1591 6.15763 19.2032 5.68797 19.5199 5.42408M17.6358 8.34463C17.9979 8.14347 18.4545 8.27392 18.6556 8.63601L18.0276 8.9849C18.6556 8.63602 18.6556 8.63601 18.6556 8.63601L18.6563 8.63732L18.6571 8.63872L18.6588 8.64176L18.6626 8.64888L18.6723 8.66723C18.6795 8.6813 18.6884 8.69906 18.6986 8.72057C18.7191 8.76359 18.7451 8.82159 18.7745 8.89514C18.8333 9.0423 18.9059 9.25124 18.9765 9.52646C19.1178 10.0774 19.25 10.8901 19.25 12.0002C19.25 13.1104 19.1178 13.9231 18.9765 14.474C18.9059 14.7492 18.8333 14.9582 18.7745 15.1053C18.7451 15.1789 18.7191 15.2369 18.6986 15.2799C18.6884 15.3014 18.6795 15.3192 18.6723 15.3333L18.6626 15.3516L18.6588 15.3587L18.6571 15.3618L18.6563 15.3632C18.6563 15.3632 18.6556 15.3645 18.0276 15.0156L18.6556 15.3645C18.4545 15.7266 17.9979 15.857 17.6358 15.6559C17.2768 15.4564 17.1455 15.0058 17.3393 14.6453L17.3443 14.635C17.3512 14.6206 17.3643 14.5919 17.3818 14.5483C17.4167 14.4611 17.4691 14.3137 17.5235 14.1015C17.6322 13.6774 17.75 12.9901 17.75 12.0002C17.75 11.0104 17.6322 10.3231 17.5235 9.89902C17.4691 9.68675 17.4167 9.53944 17.3818 9.45222C17.3643 9.40858 17.3512 9.37986 17.3443 9.36547L17.3393 9.35523C17.1455 8.99465 17.2768 8.54408 17.6358 8.34463Z"
                fill="currentColor" />
        </svg>
    @break

    @case('volume-mute')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M1.53479 10.9714C1.60847 9.76255 1.64531 9.15814 1.95854 8.57679C2.24473 8.04563 2.7923 7.53042 3.33988 7.27707C3.93921 6.99979 4.62617 6.99979 6.00008 6.99979C6.51215 6.99979 6.76819 6.99979 7.0162 6.95791C7.26138 6.9165 7.50046 6.84478 7.72795 6.74438C7.95806 6.64283 8.17181 6.50189 8.59932 6.22002L8.81825 6.07566C11.3612 4.39898 12.6327 3.56063 13.7001 3.92487C13.9047 3.9947 14.1028 4.09551 14.2797 4.21984C15.2024 4.86829 15.2725 6.37699 15.4127 9.3944C15.4646 10.5117 15.5 11.4679 15.5 11.9998C15.5 12.5317 15.4646 13.4879 15.4127 14.6052C15.2725 17.6226 15.2024 19.1313 14.2797 19.7797C14.1028 19.9041 13.9047 20.0049 13.7001 20.0747C12.6327 20.4389 11.3612 19.6006 8.81825 17.9239L8.59932 17.7796C8.17181 17.4977 7.95806 17.3567 7.72795 17.2552C7.50046 17.1548 7.26138 17.0831 7.0162 17.0417C6.76819 16.9998 6.51215 16.9998 6.00008 16.9998C4.62617 16.9998 3.93921 16.9998 3.33988 16.7225C2.7923 16.4692 2.24473 15.9539 1.95854 15.4228C1.64531 14.8414 1.60847 14.237 1.53479 13.0282C1.51299 12.6706 1.5 12.3222 1.5 11.9998C1.5 11.6774 1.51299 11.329 1.53479 10.9714Z"
                stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M22 10L18 14M18 10L22 14" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('muted')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M5 14.25V9.75C5 9.06 5.56 8.5 6.25 8.5H8.5L12 5.5V18.5L8.5 15.5H6.25C5.56 15.5 5 14.94 5 14.25Z"
                class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M15.5 9L19 15" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
            <path d="M19 9L15.5 15" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('chevron-up')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M19 15L12 9L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('chevron-down')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M19 9L12 15L5 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('chevron-left')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M15 19L9 12L15 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('chevron-right')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('expand')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path opacity="0.5" d="M22 14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            <path d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" />
            <path opacity="0.5" d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2 4.34315 2 6.22876 2 10" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" />
            <path d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 6.22876 22 10" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('heart')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <g fill="none" class="stroke-current" stroke-width="1.5" stroke-linecap="round">
                <path
                    d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" />
                <path
                    d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5"
                    class="opacity-50" />
            </g>
        </svg>
    @break

    @case('heart-bold')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M12 20.75L10.86 19.94C6.69 16.95 4 14.35 4 10.62C4 7.86 6.16 5.75 8.96 5.75C10.58 5.75 12.05 6.49 13 7.66C13.95 6.49 15.42 5.75 17.04 5.75C19.84 5.75 22 7.86 22 10.62C22 14.35 19.31 16.95 15.14 19.94L14 20.75L12 20.75Z"
                fill="currentColor" />
        </svg>
    @break

    @case('bookmark')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M8 4.5H16C17.1 4.5 18 5.4 18 6.5V19.5L12 15.75L6 19.5V6.5C6 5.4 6.9 4.5 8 4.5Z" class="stroke-current opacity-30"
                stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('share')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M9 11.5C9 12.8807 7.88071 14 6.5 14C5.11929 14 4 12.8807 4 11.5C4 10.1193 5.11929 9 6.5 9C7.88071 9 9 10.1193 9 11.5Z"
                stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M14.3206 16.8017L9 13.29" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
            <path opacity="0.5" d="M14.4207 6.83984L9.1001 10.3515" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
            <path
                d="M19 18.5C19 19.8807 17.8807 21 16.5 21C15.1193 21 14 19.8807 14 18.5C14 17.1193 15.1193 16 16.5 16C17.8807 16 19 17.1193 19 18.5Z"
                stroke="currentColor" stroke-width="1.5" />
            <path
                d="M19 5.5C19 6.88071 17.8807 8 16.5 8C15.1193 8 14 6.88071 14 5.5C14 4.11929 15.1193 3 16.5 3C17.8807 3 19 4.11929 19 5.5Z"
                stroke="currentColor" stroke-width="1.5" />
        </svg>
    @break

    @case('comment')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M7 17.5L4.5 19.5V7C4.5 5.62 5.62 4.5 7 4.5H17C18.38 4.5 19.5 5.62 19.5 7V13C19.5 14.38 18.38 15.5 17 15.5H9.5L7 17.5Z"
                class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M8 9.5H16M8 12.5H13.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('chat-round')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2S2 6.477 2 12c0 1.6.376 3.112 1.043 4.453c.178.356.237.763.134 1.148l-.595 2.226a1.3 1.3 0 0 0 1.591 1.592l2.226-.596a1.63 1.63 0 0 1 1.149.133A9.96 9.96 0 0 0 12 22Z"
                class="stroke-current" stroke-width="1.5" />
        </svg>
    @break

    @case('chat-round-dots')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2S2 6.477 2 12c0 1.6.376 3.112 1.043 4.453c.178.356.237.763.134 1.148l-.595 2.226a1.3 1.3 0 0 0 1.591 1.592l2.226-.596a1.63 1.63 0 0 1 1.149.133A9.96 9.96 0 0 0 12 22Z"
                class="stroke-current" stroke-width="1.5" />
            <path d="M8 12h.009m3.982 0H12m3.991 0H16" class="stroke-current opacity-50" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('smile')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="10" class="stroke-current opacity-50" stroke-width="1.5" />
            <path d="M9 16c.85.63 1.885 1 3 1s2.15-.37 3-1" class="stroke-current" stroke-width="1.5"
                stroke-linecap="round" />
            <path d="M16 10.5c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5s.448-1.5 1-1.5s1 .672 1 1.5" fill="currentColor" />
            <ellipse cx="9" cy="10.5" fill="currentColor" rx="1" ry="1.5" />
        </svg>
    @break

    @case('repeat')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path fill="currentColor"
                d="M9.5 19.75a.75.75 0 0 0 0-1.5zM11 5v.75a.75.75 0 0 0 .53-1.28zM9.53 2.47a.75.75 0 0 0-1.06 1.06zM9.5 18.25H9v1.5h.5zM9 5.75h2v-1.5H9zm2.53-1.28l-2-2l-1.06 1.06l2 2zM1.25 12A7.75 7.75 0 0 0 9 19.75v-1.5A6.25 6.25 0 0 1 2.75 12zm1.5 0A6.25 6.25 0 0 1 9 5.75v-1.5A7.75 7.75 0 0 0 1.25 12z" />
            <path fill="currentColor" opacity="0.5"
                d="M13 19v-.75a.75.75 0 0 0-.53 1.28zm1.47 2.53a.75.75 0 1 0 1.06-1.06zm.03-17.28a.75.75 0 0 0 0 1.5zm.5 14h-2v1.5h2zm-2.53 1.28l2 2l1.06-1.06l-2-2zM14.5 5.75h.5v-1.5h-.5zM21.25 12A6.25 6.25 0 0 1 15 18.25v1.5A7.75 7.75 0 0 0 22.75 12zm1.5 0A7.75 7.75 0 0 0 15 4.25v1.5A6.25 6.25 0 0 1 21.25 12z" />
        </svg>
    @break

    @case('music')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M9 19C9 20.6569 7.65685 22 6 22C4.34315 22 3 20.6569 3 19C3 17.3431 4.34315 16 6 16C7.65685 16 9 17.3431 9 19Z"
                stroke="currentColor" stroke-width="1.5" />
            <path
                d="M21 17C21 18.6569 19.6569 20 18 20C16.3431 20 15 18.6569 15 17C15 15.3431 16.3431 14 18 14C19.6569 14 21 15.3431 21 17Z"
                stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5" />
            <path
                d="M15.7351 3.75466L11.7351 5.08799C10.4151 5.52801 9.75503 5.74801 9.37752 6.27179C9 6.79556 9 7.49128 9 8.88273V11.9997L21 7.99969V7.54939C21 5.01693 21 3.7507 20.1694 3.15206C19.3388 2.55341 18.1376 2.95383 15.7351 3.75466Z"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('menu-dots')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
            <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
            <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
        </svg>
    @break

    @case('send')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M18.6357 15.6701L20.3521 10.5208C21.8516 6.02242 22.6013 3.77322 21.414 2.58595C20.2268 1.39869 17.9776 2.14842 13.4792 3.64788L8.32987 5.36432C4.69923 6.57453 2.88392 7.17964 2.36806 8.06698C1.87731 8.91112 1.87731 9.95369 2.36806 10.7978C2.88392 11.6852 4.69923 12.2903 8.32987 13.5005C8.91282 13.6948 9.2043 13.792 9.44793 13.9551C9.68404 14.1131 9.88687 14.316 10.0449 14.5521C10.208 14.7957 10.3052 15.0872 10.4995 15.6701C11.7097 19.3008 12.3148 21.1161 13.2022 21.6319C14.0463 22.1227 15.0889 22.1227 15.933 21.6319C16.8204 21.1161 17.4255 19.3008 18.6357 15.6701Z"
                stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M17.7894 6.21088L13.5789 10.375" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('link')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path
                d="M10.0464 14C8.54044 12.4882 8.67609 9.90087 10.3494 8.22108L15.197 3.35462C16.8703 1.67483 19.4476 1.53865 20.9536 3.05046C22.4596 4.56228 22.3239 7.14956 20.6506 8.82935L18.2268 11.2626"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            <path opacity="0.5"
                d="M13.9536 10C15.4596 11.5118 15.3239 14.0991 13.6506 15.7789L11.2268 18.2121L8.80299 20.6454C7.12969 22.3252 4.55237 22.4613 3.0464 20.9495C1.54043 19.4377 1.67609 16.8504 3.34939 15.1706L5.77323 12.7373"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('live')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path opacity="0.5"
                d="M19.1414 5.00003C20.9097 6.80378 22 9.27458 22 12C22 14.7578 20.8836 17.2549 19.0782 19.064M5 19.1415C3.14864 17.3265 2 14.7974 2 12C2 9.235 3.12222 6.73208 4.93603 4.92188"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path opacity="0.5"
                d="M16.2849 8.04397C17.3458 9.05877 18 10.4488 18 11.9822C18 13.5338 17.3302 14.9386 16.2469 15.9564M7.8 16C6.68918 14.9789 6 13.556 6 11.9822C6 10.4266 6.67333 9.01843 7.76162 8"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path
                d="M13.6563 10.4511C14.5521 11.1088 15 11.4376 15 12C15 12.5624 14.5521 12.8912 13.6563 13.5489C13.4091 13.7304 13.1638 13.9014 12.9384 14.0438C12.7407 14.1688 12.5168 14.298 12.2849 14.4249C11.3913 14.914 10.9444 15.1586 10.5437 14.8878C10.1429 14.617 10.1065 14.0502 10.0337 12.9166C10.0131 12.596 10 12.2817 10 12C10 11.7183 10.0131 11.404 10.0337 11.0834C10.1065 9.94977 10.1429 9.38296 10.5437 9.1122C10.9444 8.84144 11.3913 9.08599 12.2849 9.57509C12.5168 9.70198 12.7407 9.83123 12.9384 9.95619C13.1638 10.0986 13.4091 10.2696 13.6563 10.4511Z"
                stroke="currentColor" stroke-width="1.5" />
        </svg>
    @break

    @case('eye')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M2.75 12C4.35 8.83 7.66 6.75 12 6.75C16.34 6.75 19.65 8.83 21.25 12C19.65 15.17 16.34 17.25 12 17.25C7.66 17.25 4.35 15.17 2.75 12Z" class="stroke-current opacity-30" stroke-width="1.5" />
            <circle cx="12" cy="12" r="2.5" class="stroke-current" stroke-width="1.5" />
        </svg>
    @break

    @case('sun')
    @case('sun-1')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="4" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M12 3V5M12 19V21M21 12H19M5 12H3M18.36 5.64L16.95 7.05M7.05 16.95L5.64 18.36M18.36 18.36L16.95 16.95M7.05 7.05L5.64 5.64" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('moon')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M19 14.5A7.5 7.5 0 1 1 9.5 5C9.5 10.25 13.75 14.5 19 14.5Z" class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('bell')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <g fill="none" class="stroke-current" stroke-width="1.5">
                <path
                    d="M18.75 9.71v-.705C18.75 5.136 15.726 2 12 2S5.25 5.136 5.25 9.005v.705a4.4 4.4 0 0 1-.692 2.375L3.45 13.81c-1.011 1.575-.239 3.716 1.52 4.214a25.8 25.8 0 0 0 14.06 0c1.759-.498 2.531-2.639 1.52-4.213l-1.108-1.725a4.4 4.4 0 0 1-.693-2.375Z" />
                <path d="M7.5 19c.655 1.748 2.422 3 4.5 3s3.845-1.252 4.5-3" class="opacity-50" stroke-linecap="round" />
            </g>
        </svg>
    @break

    @case('chat-round-dots')
        @include('components.icon.solar', ['name' => 'comment', 'class' => $class, 'attributes' => $attributes])
    @break

    @case('settings')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="3" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M12 4V6M12 18V20M20 12H18M6 12H4M17.66 6.34L16.24 7.76M7.76 16.24L6.34 17.66M17.66 17.66L16.24 16.24M7.76 7.76L6.34 6.34" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('video-frame')
    @case('video-play')
    @case('video-library')
    @case('clapperboard-play')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="3.75" y="6" width="16.5" height="12" rx="2.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M10 9.5V14.5L14.5 12L10 9.5Z" class="stroke-current" stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('music-note-2')
    @case('play-circle')
        @include('components.icon.solar', ['name' => 'music', 'class' => $class, 'attributes' => $attributes])
    @break

    @case('users-group-rounded')
        @include('components.icon.solar', ['name' => 'users', 'class' => $class, 'attributes' => $attributes])
    @break

    @case('user-plus')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <g fill="none" class="stroke-current" stroke-width="1.5">
                <circle cx="12" cy="6" r="4" />
                <circle cx="17" cy="18" r="4" />
                <path d="M17 16.667v2.666M15.667 18h2.666" stroke-linecap="round" stroke-linejoin="round" />
                <path
                    d="M14 20.834c-.634.108-1.305.166-2 .166c-3.866 0-7-1.79-7-4s3.134-4 7-4c1.713 0 3.283.352 4.5.936"
                    class="opacity-50" />
            </g>
        </svg>
    @break

    @case('pen-2')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M14.5 5.5L18.5 9.5M6 18L10.2 16.9C10.5 16.82 10.77 16.66 10.99 16.44L17.7 9.73C18.49 8.94 18.49 7.66 17.7 6.87L17.13 6.3C16.34 5.51 15.06 5.51 14.27 6.3L7.56 13.01C7.34 13.23 7.18 13.5 7.1 13.8L6 18Z" class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('gallery')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="4" y="5" width="16" height="14" rx="2.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <circle cx="9" cy="10" r="1.25" fill="currentColor" />
            <path d="M6.5 16L10 12.5L12.5 15L15 12.5L17.5 15" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('gif')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="2.75" y="5" width="18.5" height="14" rx="4" class="stroke-current opacity-40" stroke-width="1.5" />
            <g fill="none" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9.5 9.75H7.9A1.65 1.65 0 0 0 6.25 11.4V12.6A1.65 1.65 0 0 0 7.9 14.25H8.5V12.75H7.25" />
                <path d="M12.05 9.75V14.25" />
                <path d="M14.25 14.25V9.75H17.75M14.25 12.1H16.9" />
            </g>
        </svg>
    @break

    @case('globe')
    @case('language')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="9.25" class="stroke-current opacity-40" stroke-width="1.5" />
            <g fill="none" class="stroke-current" stroke-width="1.5">
                <path d="M2.75 12h18.5" stroke-linecap="round" />
                <path
                    d="M12 2.75c2.45 2.35 3.7 5.6 3.7 9.25s-1.25 6.9-3.7 9.25c-2.45-2.35-3.7-5.6-3.7-9.25s1.25-6.9 3.7-9.25Z"
                    stroke-linecap="round" stroke-linejoin="round" />
            </g>
        </svg>
    @break

    @case('close-circle')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M9.5 9.5L14.5 14.5M14.5 9.5L9.5 14.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('check-circle')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M8.75 12.25L11 14.5L15.25 10.25" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('arrow-right')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M5 12H19M13.5 6.5L19 12L13.5 17.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('flag')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M6 20V5.5C6 5.22 6.22 5 6.5 5H16.8C17.66 5 18.09 6.04 17.48 6.64L16.2 7.92C15.81 8.31 15.81 8.94 16.2 9.33L17.48 10.61C18.09 11.22 17.66 12.25 16.8 12.25H6" class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('dollar')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M12 4V20M15.5 7.5C15.5 6.12 14.16 5 12.5 5H11.5C9.84 5 8.5 6.12 8.5 7.5C8.5 8.88 9.84 10 11.5 10H12.5C14.16 10 15.5 11.12 15.5 12.5C15.5 13.88 14.16 15 12.5 15H11.5C9.84 15 8.5 13.88 8.5 12.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('chart-2')
    @case('chart-square')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="4" y="4" width="16" height="16" rx="2.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M8 15L11 11.5L13.5 13.5L16 9" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('clock-circle')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M12 8V12L14.5 13.5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('palette')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <g fill="none" class="stroke-current" stroke-width="1.5">
                <path d="M2 6c0-1.4 0-2.1.272-2.635a2.5 2.5 0 0 1 1.093-1.093C3.9 2 4.6 2 6 2s2.1 0 2.635.272a2.5 2.5 0 0 1 1.093 1.093C10 3.9 10 4.6 10 6v12c0 1.4 0 2.1-.272 2.635a2.5 2.5 0 0 1-1.093 1.092C8.1 22 7.4 22 6 22s-2.1 0-2.635-.273a2.5 2.5 0 0 1-1.093-1.092C2 20.1 2 19.4 2 18z" />
                <path stroke-linecap="round" class="opacity-50" d="M7 19H5" />
                <path d="m13.314 4.929-2.142 2.142c-.578.578-.867.867-1.02 1.235C10 8.673 10 9.082 10 9.9v9.656l8.97-8.97c.99-.99 1.486-1.485 1.671-2.056a2.5 2.5 0 0 0 0-1.545c-.185-.57-.68-1.066-1.67-2.056s-1.486-1.485-2.056-1.67a2.5 2.5 0 0 0-1.545 0c-.571.185-1.066.68-2.056 1.67Z" />
                <path d="M6 22h12c1.4 0 2.1 0 2.635-.273a2.5 2.5 0 0 0 1.092-1.092C22 20.1 22 19.4 22 18s0-2.1-.273-2.635a2.5 2.5 0 0 0-1.092-1.092C20.1 14 19.4 14 18 14h-2.5" class="opacity-50" />
            </g>
        </svg>
    @break

    @case('fire')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M12.5 3.5C13.67 6.1 10.9 7.54 12.22 9.67C12.65 10.36 13.54 10.75 14.55 10.75C17.01 10.75 18.75 12.72 18.75 15.16C18.75 18.05 16.42 20.5 13.5 20.5H10.75C7.71 20.5 5.25 18.04 5.25 15C5.25 12.65 6.72 10.91 8.77 9.77C9.62 9.3 10.1 8.53 10.1 7.53C10.1 6.2 9.48 4.9 10.25 3.5C10.9 4.07 11.68 4.07 12.5 3.5Z" class="stroke-current opacity-30" stroke-width="1.5" stroke-linejoin="round" />
        </svg>
    @break

    @case('reply')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M9 17l-5-5l5-5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path opacity="0.5" d="M20 18v-2a4 4 0 0 0-4-4H4" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('trash')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M4 7h16" class="stroke-current opacity-50" stroke-width="1.5" stroke-linecap="round" />
            <path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
            <path d="M6.5 7l.72 11.17A2 2 0 0 0 9.22 20h5.56a2 2 0 0 0 2-1.83L17.5 7" class="stroke-current opacity-70" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M10 11v5M14 11v5" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('check-read')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <path d="M5 13l4 4L19 7" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('computer')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <rect x="3" y="4" width="18" height="12" rx="2" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M8 20h8M12 16v4" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('info-circle')
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" class="stroke-current opacity-30" stroke-width="1.5" />
            <path d="M12 11v5M12 8h.01" class="stroke-current" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @default
        <svg viewBox="0 0 24 24" fill="none" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" class="stroke-current opacity-30" stroke-width="1.5" />
        </svg>
@endswitch
