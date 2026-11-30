-- Exporta os lugares de Jarinu/SP do Overture Maps (tema "places") para JSON.
--
-- Requer o DuckDB (https://duckdb.org). Rode a partir da raiz do projeto:
--   duckdb -c ".read database/data/overture/export-jarinu.sql"
--
-- Troque a versão do release abaixo pela mais recente listada em
-- https://docs.overturemaps.org/release/latest/ antes de exportar.
-- Licença dos dados: CDLA-Permissive-2.0 (fontes Meta, Microsoft etc.) e
-- Apache-2.0/CC0 em algumas fontes; o campo "license" vai junto em cada registro.

INSTALL httpfs; LOAD httpfs;
INSTALL spatial; LOAD spatial;
SET s3_region = 'us-west-2';

COPY (
    SELECT
        id,
        trim(names.primary) AS name,
        basic_category AS category,
        round(confidence, 4) AS confidence,
        addresses[1].freeform AS street,
        addresses[1].postcode AS postcode,
        phones[1] AS phone,
        websites[1] AS website,
        emails[1] AS email,
        list_filter(socials, lambda s: s ILIKE '%facebook.com%')[1] AS facebook,
        list_filter(socials, lambda s: s ILIKE '%instagram.com%')[1] AS instagram,
        round(ST_Y(geometry), 6) AS lat,
        round(ST_X(geometry), 6) AS lon,
        sources[1].dataset AS source,
        sources[1].license AS license
    FROM read_parquet('s3://overturemaps-us-west-2/release/2026-11-18.0/theme=places/type=place/*', hive_partitioning = 1)
    WHERE bbox.xmin BETWEEN -46.88 AND -46.58
      AND bbox.ymin BETWEEN -23.24 AND -22.96
      AND addresses[1].locality ILIKE '%jarinu%'
      AND names.primary IS NOT NULL
    ORDER BY id
) TO 'database/data/overture/jarinu-places.json' (FORMAT json, ARRAY true);
