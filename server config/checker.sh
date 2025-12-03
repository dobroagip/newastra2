#!/bin/bash

# 🔧 Укажи список доменов
VHOSTS=("automall.in.ua " "bardahl-shop.com.ua" "dobrobut-oil.com.ua" "spma.bardahl-shop.com.ua")

echo "🧩 NGINX виртуальные хосты: базовая проверка"
echo "---------------------------------------------"

for domain in "${VHOSTS[@]}"
do
    echo -e "\n🌐 Проверка: $domain"

    # Проверка разрешения DNS
    ip=$(dig +short "$domain" | head -n 1)
    if [[ -z "$ip" ]]; then
        echo "❌ DNS не разрешается"
        continue
    else
        echo "✅ DNS → $ip"
    fi

    # Проверка HTTP
    http_code=$(curl -o /dev/null -s -w "%{http_code}" "http://$domain")
    echo "📡 HTTP статус: $http_code"

    # Проверка HTTPS
    https_code=$(curl -k -o /dev/null -s -w "%{http_code}" "https://$domain")
    echo "🔐 HTTPS статус: $https_code"

    # Проверка SSL-сертификата
    ssl_info=$(echo | openssl s_client -connect "$domain:443" -servername "$domain" 2>/dev/null | openssl x509 -noout -subject -dates)
    if [[ -n "$ssl_info" ]]; then
        echo "🔏 Сертификат найден:"
        echo "$ssl_info"
    else
        echo "⛔ Нет SSL-сертификата или порт 443 заблокирован"
    fi
done

echo -e "\n✅ Проверка завершена."
