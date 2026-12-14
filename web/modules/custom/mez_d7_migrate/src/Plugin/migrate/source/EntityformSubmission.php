<?php

namespace Drupal\mez_d7_migrate\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;
use Drupal\migrate_drupal\Plugin\migrate\source\d7\FieldableEntity;

/**
 * Reads Drupal 7 Entityform submissions.
 *
 * @MigrateSource(
 *   id = "d7_entityform_submission",
 *   source_module = "entityform"
 * )
 */
class EntityformSubmission extends FieldableEntity {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('entityform', 'e')
      ->fields('e');

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'entityform_id' => $this->t('Entityform submission ID'),
      'type' => $this->t('Entityform type'),
      'uid' => $this->t('User ID'),
      'created' => $this->t('Created timestamp'),
      'changed' => $this->t('Changed timestamp'),
      'draft' => $this->t('Draft status'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    return [
      'entityform_id' => [
        'type' => 'integer',
        'alias' => 'e',
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    if (!parent::prepareRow($row)) {
      return FALSE;
    }

    $entity_id = $row->getSourceProperty('entityform_id');
    $bundle = $row->getSourceProperty('type');

    // Discover fields attached to this Entityform bundle.
    $fields = $this->getFields('entityform', $bundle);

    foreach ($fields as $field_name => $field_info) {

      // Retrieve field values.
      $values = $this->getFieldValues(
        'entityform',
        $field_name,
        $entity_id
      );

      $row->setSourceProperty($field_name, $values);
    }

    return TRUE;
  }

}
