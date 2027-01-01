<?php

declare(strict_types=1);

namespace WebtreesShare;

use Fisharebest\Webtrees\DB;

/**
 * One table: a request and its (optional) response live in the same row.
 * The guest only ever sees request_data (a frozen snapshot taken at creation time),
 * never a live lookup of the record - so there is nothing else to store or join.
 *
 * Sites that come from webtrees 2.2 already have the table (created by version 0.x); it is left as it is.
 */
final class RequestTable
{
    public const string NAME = 'webtreesshare_request';

    public static function create(): void
    {
        if (DB::hasTable(self::NAME)) {
            return;
        }

        $table = DB::table(
            name: self::NAME,
            columns: [
                DB::integer(name: 'id')->autoIncrement()->notNull(),
                DB::integer(name: 'gedcom_id')->notNull(),
                DB::varchar(name: 'xref', length: 20)->notNull(),
                DB::integer(name: 'creator_user_id')->notNull(),
                DB::varchar(name: 'token', length: 64)->notNull(),
                DB::text(name: 'request_data')->notNull(),
                DB::text(name: 'response_data'),
                DB::varchar(name: 'status', length: 10)->default('pending')->notNull(),
                DB::datetime(name: 'created_at')->notNull(),
                DB::datetime(name: 'expires_at')->notNull(),
                DB::datetime(name: 'responded_at'),
                DB::datetime(name: 'applied_at'),
            ],
            primary_key: DB::primaryKey(columns: ['id']),
            indexes: [
                DB::unique(name: 'webtreesshare_request_token_unique', columns: ['token']),
                DB::index(name: 'webtreesshare_request_creator_user_id_status_index', columns: ['creator_user_id', 'status']),
            ],
            foreign_keys: [
                DB::foreignKey(name: 'webtreesshare_request_gedcom_id_foreign', columns: ['gedcom_id'], foreign_table: 'gedcom', foreign_columns: ['gedcom_id']),
                DB::foreignKey(name: 'webtreesshare_request_creator_user_id_foreign', columns: ['creator_user_id'], foreign_table: 'user', foreign_columns: ['user_id']),
            ],
        );

        $connection = DB::connection();

        foreach ($connection->adaptor()->createTableSQL($table->withPrefix($connection->prefix())) as $statement) {
            $connection->exec($statement);
        }
    }
}
