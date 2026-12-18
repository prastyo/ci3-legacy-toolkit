<?php

namespace Ci3LegacyToolkit\Database;

/**
 * Builds SQL Server OFFSET/FETCH pagination values.
 *
 * Compatible with PHP 5.6 and SQL Server 2012 or later.
 */
class SqlServerPagination
{
    /**
     * Build normalized pagination values and a SQL Server clause.
     *
     * The SQL query using this clause must already contain an ORDER BY clause.
     *
     * @param int $page Current page, starting from 1.
     * @param int $perPage Requested number of rows per page.
     * @param int $maxPerPage Maximum allowed page size.
     * @return array
     */
    public static function build($page, $perPage, $maxPerPage = 1000)
    {
        $page = (int) $page;
        $perPage = (int) $perPage;
        $maxPerPage = (int) $maxPerPage;

        if ($page < 1) {
            $page = 1;
        }

        if ($maxPerPage < 1) {
            $maxPerPage = 1000;
        }

        if ($perPage < 1) {
            $perPage = 1;
        }

        if ($perPage > $maxPerPage) {
            $perPage = $maxPerPage;
        }

        $offset = ($page - 1) * $perPage;

        return array(
            'page' => $page,
            'per_page' => $perPage,
            'offset' => $offset,
            'limit' => $perPage,
            'sql' => sprintf(
                'OFFSET %d ROWS FETCH NEXT %d ROWS ONLY',
                $offset,
                $perPage
            )
        );
    }
}
