#include "main.h"
enum MenuLevel {
     setup,
     home,
     exec
};
class Menu {
      public:
             MenuLevel level;
             bool SetupCompleted;
             void Welcome(Menu *sub);
             void wrap_exact(string line, int tabs, int newline);
             void MainSwitchPanel(Menu *sub);
             void MainMenuPanel(Menu *sub);
             void MainSetupPanel(Menu *sub);
             void MainExecPanel(Menu *sub);
             void ErrorQuit(Menu *sub);
             void InputLine(Menu *sub);
      private:
              string LastCommand;
};
