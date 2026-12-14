<?php

namespace Drupal\mez_d7_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Builds Webform submission data.
 *
 * @MigrateProcessPlugin(
 *   id = "webform_data"
 * )
 */
class WebformData extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {

    $mapping = $this->configuration['mapping'];
    $data = [];

    foreach ($mapping as $webform_key => $config) {
      $source_field = is_array($config)
        ? (isset($config[0]) ? $config[0]['source'] : $config['source'])
        : $config;

      $field_values = $row->getSourceProperty($source_field);

      if (!is_array($field_values)) {
        $data[$webform_key] = $field_values;
        continue;
      }

      $values = [];

      foreach ($field_values as $item) {
        if (!is_array($item)) {
          $values[] = $item;
          continue;
        }

        // Drupal 7 Entity Reference.
        if (isset($item['field_' . $source_field . '_target_id'])) {
          $values[] = $item['field_' . $source_field . '_target_id'];
        }
        elseif (isset($item['target_id'])) {
          $values[] = $item['target_id'];
        }
        elseif (isset($item['nid'])) {
          $values[] = $item['nid'];
        }
        elseif (isset($item['tid'])) {
          $values[] = $item['tid'];
        }
        elseif (isset($item['uid'])) {
          $values[] = $item['uid'];
        }
        elseif (isset($item['fid'])) {
          $values[] = $item['fid'];
        }
        elseif (isset($item['email'])) {
          $values[] = $item['email'];
        }
        elseif (isset($item['value'])) {
          $values[] = $item['value'];
        }
      }

      if ($source_field === 'field_application_scoresheet' && !empty($item['url'])) {
        $data[$webform_key] = [
          'title' => $item['title'],
          'url' => $item['url'],
        ];
      }
      else {
        $data[$webform_key] = count($values) === 1
          ? reset($values)
          : implode(',', $values);
      }
    }

    return $data;
  }

}
