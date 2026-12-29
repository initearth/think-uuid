import { defineConfig } from 'vitepress'

export default defineConfig({
  base: '/think-uuid/',
  lang: 'zh-CN',
  title: 'think-uuid',
  description: 'ThinkPHP 8 专用 UUID 生成与解析组件，基于 ramsey/uuid',
  lastUpdated: true,
  cleanUrls: true,

  themeConfig: {
    nav: [
      { text: '首页', link: '/' },
      { text: '指南', link: '/guide/getting-started' },
      { text: 'API 参考', link: '/api/uuid' },
    ],

    sidebar: [
      {
        text: '指南',
        items: [
          { text: '快速开始', link: '/guide/getting-started' },
          { text: '配置说明', link: '/guide/configuration' },
          { text: '基本用法', link: '/guide/usage' },
          { text: 'ThinkPHP 8 集成', link: '/guide/integration' },
        ],
      },
      {
        text: 'API 参考',
        items: [
          { text: 'Uuid 服务', link: '/api/uuid' },
          { text: '枚举与服务类', link: '/api/enums' },
        ],
      },
    ],

    search: {
      provider: 'local',
    },

    socialLinks: [
      { icon: 'github', link: 'https://github.com/initearth/think-uuid' },
    ],

    footer: {
      message: '基于 ThinkPHP 8 与 ramsey/uuid 构建',
      copyright: 'MIT Licensed | Copyright © initearth',
    },
  },
})
