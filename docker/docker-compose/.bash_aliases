alias ..='cd ..'
alias ...='cd ../..'
alias ....='cd ../../..'

alias c='clear'
alias h='cd ~/'
alias hc='h && c'
alias back='cd $OLDPWD'

alias ff='find . -type f -name'
alias fd='find . -type d -name'

alias now='date +%T'

alias art='php artisan'

alias pt='php artisan test'
alias pf='php artisan test --filter'
alias composer='COMPOSER_MEMORY_LIMIT=-1 composer'
