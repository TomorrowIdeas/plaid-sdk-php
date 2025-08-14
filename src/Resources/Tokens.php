<?php

namespace TomorrowIdeas\Plaid\Resources;

use TomorrowIdeas\Plaid\Entities\User;
use TomorrowIdeas\Plaid\PlaidRequestException;
use TomorrowIdeas\Plaid\Entities\AccountFilters;

class Tokens extends AbstractResource
{
 	/**
	 * Create a Link Token.
	 *
	 * @param string $client_name
	 * @param string $language Possible values are: en, fr, es, nl
	 * @param array<string> $country_codes Possible values are: CA, FR, IE, NL, ES, GB, US
	 * @param array<string> $params An array of additional parameters to pass to the Plaid API.
	 * @throws PlaidRequestException
	 * @return object
     * @see https://plaid.com/docs/api/link/#linktokencreate
	 */
	public function create(
		string $client_name,
		string $language = 'en',
		array $country_codes = [],
		array $params = []
	): object {
		$params = $params + [
			"client_name" => $client_name,
			"language" => $language,
			"country_codes" => $country_codes,
		];
		return $this->sendRequest(
			"post",
			"link/token/create",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Get information about a previously created Link token.
	 *
	 * @param string $link_token
	 * @throws PlaidRequestException
	 * @return object
	 */
	public function get(string $link_token): object
	{
		$params = [
			"link_token" => $link_token,
		];

		return $this->sendRequest(
			"post",
			"link/token/get",
			$this->paramsWithClientCredentials($params)
		);
	}
}
