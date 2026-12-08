<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class MenuHelper
{
    public static function getMainNavItems()
    {
        $items = [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/admin',
            ],
        ];

        // Posts
        if (checkUserPermission('add_post') || checkUserPermission('manage_own_posts') || checkUserPermission('manage_all_posts')) {
            $postSubItems = [
                ['name' => 'All Posts', 'path' => '/admin/posts', 'pro' => false],
            ];
            if (checkUserPermission('add_post')) {
                $postSubItems[] = ['name' => 'Add Post', 'path' => '/admin/post-format', 'pro' => false];
            }
            $postSubItems[] = ['name' => 'Pending Posts', 'path' => '/admin/posts?filter=pending', 'pro' => false];
            $postSubItems[] = ['name' => 'Drafts', 'path' => '/admin/posts?filter=drafts', 'pro' => false];
            $postSubItems[] = ['name' => 'Scheduled Posts', 'path' => '/admin/posts?filter=scheduled', 'pro' => false];

            $items[] = [
                'icon' => 'posts',
                'name' => 'Posts',
                'subItems' => $postSubItems,
            ];
        }

        // Categories
        if (checkUserPermission('manage_categories')) {
            $items[] = [
                'icon' => 'categories',
                'name' => 'Categories',
                'subItems' => [
                    ['name' => 'Categories', 'path' => '/admin/categories', 'pro' => false],
                    ['name' => 'Subcategories', 'path' => '/admin/subcategories', 'pro' => false]
                ],
            ];
        }

        // Navigation Management (Header Menu)
        if (Auth::user() && (Auth::user()->role === 'admin' || checkUserPermission('general_settings'))) {
            $items[] = [
                'icon' => 'navigation',
                'name' => 'Navigation',
                'path' => '/admin/navigation',
            ];
            $items[] = [
                'icon' => 'pages',
                'name' => 'Pages',
                'path' => '/admin/pages',
            ];
        }

        // Comments & Rating Reviews
        if (checkUserPermission('manage_comments')) {
            $items[] = [
                'icon' => 'comments',
                'name' => 'Comments',
                'subItems' => [
                    ['name' => 'Pending Comments', 'path' => '/admin/pending-comments', 'pro' => false],
                    ['name' => 'Approved Comments', 'path' => '/admin/comments', 'pro' => false],
                ],
            ];
            $items[] = [
                'icon' => 'star',
                'name' => 'Rating Reviews',
                'path' => '/admin/rating-reviews',
            ];
            $items[] = [
                'icon' => 'discussions',
                'name' => 'Discussions',
                'path' => '/admin/discussions',
            ];
            $items[] = [
                'icon' => 'mail',
                'name' => 'Contact Messages',
                'path' => '/admin/contact-messages',
            ];
        }

        // Competitions Management
        if (Auth::user() && (Auth::user()->role === 'admin' || checkUserPermission('manage_all_posts'))) {
            $items[] = [
                'icon' => 'trophy',
                'name' => 'Competitions',
                'subItems' => [
                    ['name' => 'All Competitions', 'path' => '/admin/competitions', 'pro' => false],
                    ['name' => 'Entry Requests', 'path' => '/admin/competitions/entries', 'pro' => false],
                ],
            ];
        }

        // Users Management
        if (checkUserPermission('manage_users')) {
            $items[] = [
                'icon' => 'users',
                'name' => 'Users',
                'subItems' => [
                    ['name' => 'All Users', 'path' => '/admin/users', 'pro' => false],
                ],
            ];
        }

        // Roles & Permissions
        if (Auth::user() && (Auth::user()->role === 'admin' || checkUserPermission('general_settings'))) {
            $items[] = [
                'icon' => 'shield',
                'name' => 'Roles & Permissions',
                'path' => '/admin/roles-permissions',
            ];
        }

        return $items;
    }

    public static function getOthersItems()
    {
        return [];
    }

    public static function getMenuGroups()
    {
        return [
            [
                'title' => 'Menu',
                'items' => self::getMainNavItems()
            ]
        ];
    }

    public static function isActive($path)
    {
        return request()->is(ltrim($path, '/'));
    }

    public static function getIconSvg($iconName)
    {
        $icons = [
            'posts' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>',
            'pages' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>',
            'comments' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>',
            'discussions' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4c0-1.1.9-2 2-2h8a2 2 0 0 1 2 2v5Z"></path><path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"></path></svg>',
            'mail' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>',
            'star' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>',
            'trophy' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path></svg>',
            'categories' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H20M4 12H20M4 18H12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="18" cy="18" r="3" stroke="currentColor" stroke-width="2"/></svg>',
            'navigation' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>',
            'dashboard' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z" fill="currentColor"></path></svg>',
            'users' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'shield' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
            'user-profile' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>',
        ];

        return $icons[$iconName] ?? '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle></svg>';
    }
}
