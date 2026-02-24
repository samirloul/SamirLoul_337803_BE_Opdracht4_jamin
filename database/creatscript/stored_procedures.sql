USE jamin_opdracht4;
DROP PROCEDURE IF EXISTS sp_get_allergenen_overzicht;

DELIMITER $$

CREATE PROCEDURE sp_get_allergenen_overzicht(
  IN p_allergeen_id INT,
  IN p_page INT,
  IN p_pagesize INT
)
BEGIN
  DECLARE v_offset INT;
  SET v_offset = (p_page - 1) * p_pagesize;

  SELECT
    pr.Id          AS ProductId,
    pr.Naam        AS ProductNaam,
    al.Id          AS AllergeenId,
    al.Naam        AS AllergeenNaam,
    al.Omschrijving,
    mg.AantalAanwezig
  FROM ProductPerAllergeen ppa
  JOIN Product pr     ON pr.Id = ppa.ProductId
  JOIN Allergeen al   ON al.Id = ppa.AllergeenId
  LEFT JOIN Magazijn mg ON mg.ProductId = pr.Id
  WHERE
    (p_allergeen_id IS NULL OR p_allergeen_id = 0 OR al.Id = p_allergeen_id)
    AND pr.IsActief = b'1'
    AND ppa.IsActief = b'1'
    AND al.IsActief = b'1'
  ORDER BY pr.Naam ASC
  LIMIT p_pagesize OFFSET v_offset;
END$$

DELIMITER ;

USE jamin_opdracht4;
DROP PROCEDURE IF EXISTS sp_get_leverancier_by_product;

DELIMITER $$

CREATE PROCEDURE sp_get_leverancier_by_product(IN p_product_id INT)
BEGIN
  -- “Meest relevante” leverancier: neem de leverancier met de nieuwste DatumLevering
  SELECT
    lev.Id AS LeverancierId,
    lev.Naam AS LeverancierNaam,
    lev.ContactPersoon,
    lev.Mobiel,
    ct.Stad,
    ct.Straat,
    ct.Huisnummer,
    ct.Postcode
  FROM ProductPerLeverancier ppl
  JOIN Leverancier lev ON lev.Id = ppl.LeverancierId
  LEFT JOIN Contact ct ON ct.Id = lev.ContactId
  WHERE ppl.ProductId = p_product_id
  ORDER BY ppl.DatumLevering DESC
  LIMIT 1;
END$$

DELIMITER ;