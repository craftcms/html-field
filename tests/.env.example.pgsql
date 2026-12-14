APP_ID=CraftCMS
SECURITY_KEY=UPzGqJJMCTM4n07jkqaFNaVoof6j_Xgo

CRAFT_DB_DRIVER=pgsql
CRAFT_DB_DSN="pgsql:host=127.0.0.1;port=5432;dbname=craft_test"
# Empty, so a URL a Craft project sets for its own database can’t replace the DSN
CRAFT_DB_URL=
CRAFT_DB_USER=root
CRAFT_DB_PASSWORD=
CRAFT_DB_SCHEMA=public
CRAFT_DB_TABLE_PREFIX=

# Set this to the `entryUrl` param in the `codeception.yml` file.
DEFAULT_SITE_URL="https://test.craftcms.test/index.php"
FROM_EMAIL_NAME="Craft CMS"
FROM_EMAIL_ADDRESS="info@craftcms.com"
