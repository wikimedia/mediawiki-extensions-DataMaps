<?php
namespace MediaWiki\Extension\DataMaps\Content\JsonSchemaEx;

use JsonSchema\ConstraintError;
use JsonSchema\Constraints\NumberConstraint;
use JsonSchema\Entity\JsonPointer;

/**
 * The NumberConstraint Constraints, validates an number against a given schema
 *
 * (#706 backport )
 *
 * @author Robert Schönthal <seroscho@googlemail.com>
 * @author Bruno Prieto Reis <bruno.p.reis@gmail.com>
 */
class NumberConstraintEx extends NumberConstraint {
    /**
     * {@inheritdoc}
     */
    public function check( &$element, $schema = null, ?JsonPointer $path = null, $i = null ): void {
        // Verify minimum
        if ( isset( $schema->exclusiveMinimum ) && filter_var( $schema->exclusiveMinimum, FILTER_VALIDATE_BOOLEAN ) ) {
            // Draft 4 schema
            if ( isset( $schema->minimum ) ) {
                if ( $schema->exclusiveMinimum && $element <= $schema->minimum ) {
                    $this->addError(
                        ConstraintError::EXCLUSIVE_MINIMUM(),
                        $path,
                        [ 'minimum' => $schema->minimum ]
                    );
                } elseif ( $element < $schema->minimum ) {
                    $this->addError(
                        ConstraintError::MINIMUM(),
                        $path,
                        [ 'minimum' => $schema->minimum ]
                    );
                }
            } else {
                $this->addError(
                    ConstraintError::MISSING_MINIMUM(),
                    $path
                );
            }
        } elseif ( isset( $schema->exclusiveMinimum ) && filter_var( $schema->exclusiveMinimum, FILTER_VALIDATE_INT ) ) {
            // Draft 6 schema
            if ( $element <= $schema->exclusiveMinimum ) {
                $this->addError(
                    ConstraintError::EXCLUSIVE_MINIMUM(),
                    $path,
                    [ 'minimum' => $schema->exclusiveMinimum ]
                );
            }
        } elseif ( isset( $schema->minimum ) && $element < $schema->minimum ) {
            $this->addError(
                ConstraintError::MINIMUM(),
                $path,
                [ 'minimum' => $schema->minimum ]
            );
        }

        // Verify maximum
        if ( isset( $schema->exclusiveMaximum ) && filter_var( $schema->exclusiveMaximum, FILTER_VALIDATE_BOOLEAN ) ) {
            // Draft 4 schema
            if ( isset( $schema->maximum ) ) {
                if ( $schema->exclusiveMaximum && $element >= $schema->maximum ) {
                    $this->addError(
                        ConstraintError::EXCLUSIVE_MAXIMUM(),
                        $path,
                        [ 'maximum' => $schema->maximum ]
                    );
                } elseif ( $element > $schema->maximum ) {
                    $this->addError(
                        ConstraintError::MAXIMUM(),
                        $path,
                        [ 'maximum' => $schema->maximum ]
                    );
                }
            } else {
                $this->addError(
                    ConstraintError::MISSING_MAXIMUM(),
                    $path
                );
            }
        } elseif ( isset( $schema->exclusiveMaximum ) && filter_var( $schema->exclusiveMaximum, FILTER_VALIDATE_INT ) ) {
            // Draft 6 schema
            if ( $element >= $schema->exclusiveMaximum ) {
                $this->addError(
                    ConstraintError::EXCLUSIVE_MAXIMUM(),
                    $path,
                    [ 'exclusiveMaximum' => $schema->exclusiveMaximum ]
                );
            }
        } elseif ( isset( $schema->maximum ) && $element > $schema->maximum ) {
            $this->addError(
                ConstraintError::MAXIMUM(),
                $path,
                [ 'maximum' => $schema->maximum ]
            );
        }

        // Verify divisibleBy - Draft v3
        if ( isset( $schema->divisibleBy ) && $this->fmod( $element, $schema->divisibleBy ) != 0 ) {
            $this->addError(
                ConstraintError::DIVISIBLE_BY(),
                $path,
                [ 'divisibleBy' => $schema->divisibleBy ]
            );
        }

        // Verify multipleOf - Draft v4
        if ( isset( $schema->multipleOf ) && $this->fmod( $element, $schema->multipleOf ) != 0 ) {
            $this->addError(
                ConstraintError::MULTIPLE_OF(),
                $path,
                [ 'multipleOf' => $schema->multipleOf ]
            );
        }

        $this->checkFormat( $element, $schema, $path, $i );
    }

    private function fmod( $number1, $number2 ) {
        $modulus = ( $number1 - round( $number1 / $number2 ) * $number2 );
        $precision = 0.0000000001;

        if ( -$precision < $modulus && $modulus < $precision ) {
            return 0.0;
        }

        return $modulus;
    }
}
