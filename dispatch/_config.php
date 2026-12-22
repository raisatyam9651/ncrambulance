<?php
/**
 * First login for the ambulance finder (/dispatch/). Only a bcrypt hash is kept here; the password itself
 * was handed to the owner separately. After it is changed in Settings, the new hash is stored on the
 * server (outside the website folder) and this one is no longer used.
 */
define('DP_INITIAL_HASH', '$2y$12$xD6m0XEQgEY56dtr6NWHsOvqunuvgxJj2JfAJqpjoEzJwJwqAwg8u');
