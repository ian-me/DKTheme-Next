<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,minimum-scale=1,user-scalable=no" />
  <meta name="theme-color" content="#f6f8fc" />
  <link rel="icon" type="image/svg+xml" href="/theme/{{$theme}}/favicon.svg" />
  <title>{{$title}}</title>
  <link rel="stylesheet" crossorigin href="/theme/DKTheme/assets/index-BHJ3e_Ox.css" />
  <script>
    window.routerBase = "/";
    window.settings = {
      title: @json($title ?? 'XBoard'),
      description: @json($description ?? ''),
      logo: @json($logo ?? ''),
      version: @json($version ?? '')
    };
    window.themeConfig = {
      apiBaseUrl: "/",
      telegramContactLabel: @json($theme_config['telegram_contact_label'] ?? ''),
      telegramContactUrl: @json($theme_config['telegram_contact_url'] ?? ''),
      telegramGroupLabel: @json($theme_config['telegram_group_label'] ?? ''),
      telegramGroupUrl: @json($theme_config['telegram_group_url'] ?? '')
    };
  </script>
  <script type="module" crossorigin src="/theme/DKTheme/assets/index-BJ-xOZ-C.js"></script>
</head>
<body>
  <div id="root"></div>
  {!! $theme_config['custom_html'] ?? '' !!}
</body>
</html>
