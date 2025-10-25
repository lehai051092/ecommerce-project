#!/bin/sh

chmod +x bin/*
bin/magento main:en
composer install &&
bin/magento c:f > /dev/null && echo "Done flush cache" &&
bin/magento s:d:c > /dev/null && echo "Done setup di compile" &&
bin/magento s:up > /dev/null && echo "Done upgrade" &&

echo "Deploy frontend"
bin/magento setup:static-content:deploy -f > var/log/project-deploy-frontend.log
echo "Done frontend"

echo "Deploy admin"
bin/magento s:s:d -f -a adminhtml > var/log/project-deploy-admin.log
echo "Done admin"

echo "Reindex"
bin/magento indexer:reindex
echo "Done reindex"

bin/magento main:di
echo "Done"
