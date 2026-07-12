<?php
App::uses('AppModel', 'Model');

class InstituteProfile extends AppModel {

    public $useTable = 'institute_profiles'; // table name

    public $primaryKey = 'id';

    public $belongsTo = [
        'Tutor' => [
            'className' => 'Tutor',
            'foreignKey' => 'tutor_id'
        ]
    ];
}
