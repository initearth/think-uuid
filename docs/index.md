---
layout: home

hero:
  name: think-uuid
  text: ThinkPHP 8 专用 UUID 组件
  tagline: 基于 ramsey/uuid，支持 v1 ~ v8，原生融入 ThinkPHP 8 容器、门面与配置体系
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/getting-started
    - theme: alt
      text: API 参考
      link: /api/uuid

features:
  - title: 完整版本支持
    details: 覆盖 UUID v1、v3、v4、v5、v6、v7、v8，v7 时间戳有序，适合数据库主键。
  - title: 原生适配 ThinkPHP 8
    details: 通过服务自动发现注册，'uuid' 与 Uuid::class 共享单例，支持构造函数依赖注入与门面调用。
  - title: PHP 8.3 类型安全
    details: 使用 UuidVersion / UuidFormat 枚举、只读类与构造期配置校验，错误尽早暴露。
---
