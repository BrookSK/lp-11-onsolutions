<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/machine-learning-para-empresas/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Machine Learning para Empresas | ON Solutions Brasil",
    "description": "Machine learning para empresas: seus dados guardam padrões que ninguém vê a olho nu e a ON transforma isso em previsão. Peça orçamento no WhatsApp.",
    "keywords": "machine learning para empresas, aprendizado de máquina, previsão de demanda, modelos preditivos, ciência de dados, análise preditiva, consultoria em machine learning",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Machine Learning para Empresas | ON Solutions Brasil",
    "og_description": "Machine learning para empresas: seus dados guardam padrões que ninguém vê a olho nu e a ON transforma isso em previsão. Peça orçamento no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Machine learning para empresas | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/on-logo.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Machine learning para empresas",
    "service_type": "Machine learning",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$BnRR1oFvRmksdF4vQkljt.YeCVfZOlqQEIsPwea8EHPArSJe9kvpa"
  }
}
JSON;
return json_decode($json, true);
