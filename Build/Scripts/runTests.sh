#!/usr/bin/env bash

#
# Local test matrix runner for newsletter_subscribe.
#
# This project is deployed manually (ssh/rsync), there is no CI/CD pipeline.
# This script exists purely so the TYPO3 13.4 / 14.4 compatibility claim can
# be checked on a developer machine (or inside ddev) before a release.
#
# Usage:
#   Build/Scripts/runTests.sh -t 13.4 -s unit
#   Build/Scripts/runTests.sh -t 14.4 -s functional
#   Build/Scripts/runTests.sh -t 13.4 -s all
#
# Requires: php, composer. Functional tests additionally need a reachable
# database; configure it via the typo3DatabaseDriver/-Host/-Name/-Username/
# -Password environment variables (see typo3/testing-framework docs) or run
# this script inside `ddev ssh`.
#

set -euo pipefail

TYPO3_VERSION="13.4"
SUITE="all"

while getopts "t:s:" option; do
    case ${option} in
        t) TYPO3_VERSION=${OPTARG} ;;
        s) SUITE=${OPTARG} ;;
        *)
            echo "Usage: $0 -t <13.4|14.4> -s <unit|functional|all>"
            exit 1
            ;;
    esac
done

case ${TYPO3_VERSION} in
    13.4) CORE_CONSTRAINT="^13.4" ;;
    14.4) CORE_CONSTRAINT="^14.4" ;;
    *)
        echo "Unsupported TYPO3 version '${TYPO3_VERSION}', use 13.4 or 14.4"
        exit 1
        ;;
esac

echo "==> Installing dependencies against typo3/cms-core ${CORE_CONSTRAINT}"
composer require --no-update --no-interaction \
    "typo3/cms-core:${CORE_CONSTRAINT}" \
    "typo3/cms-extbase:${CORE_CONSTRAINT}" \
    "typo3/cms-frontend:${CORE_CONSTRAINT}" \
    "typo3/cms-scheduler:${CORE_CONSTRAINT}"
composer update --no-interaction --prefer-dist

run_unit() {
    echo "==> Running unit tests against TYPO3 ${TYPO3_VERSION}"
    vendor/bin/phpunit -c Build/UnitTests.xml
}

run_functional() {
    echo "==> Running functional tests against TYPO3 ${TYPO3_VERSION}"
    vendor/bin/phpunit -c Build/FunctionalTests.xml
}

case ${SUITE} in
    unit) run_unit ;;
    functional) run_functional ;;
    all)
        run_unit
        run_functional
        ;;
    *)
        echo "Unsupported suite '${SUITE}', use unit, functional or all"
        exit 1
        ;;
esac
